<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Testimonial;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect('/admin');
        }

        $products = Catalog::orderBy('name')->get();
        $myTestimonials = $user->testimonials()->with('catalog')->latest()->get();

        return view('dashboard', [
            'title' => 'Dashboard | Artus Catus',
            'user' => $user,
            'products' => $products,
            'myTestimonials' => $myTestimonials,
        ]);
    }

    public function admin()
    {
        // 1. Statistik Stok Inventory (untuk kartu KPI & Doughnut Chart.js)
        $activeInventory = Inventory::whereHas('variant');

        $availableStockCount = (clone $activeInventory)->where('availability', 'Tersedia')->count();
        $lowStockOnlyCount = (clone $activeInventory)->where('availability', 'Hampir habis')->count();
        $outOfStockCount = (clone $activeInventory)->where('availability', 'Habis')->count();
        $lowStockCount = $lowStockOnlyCount + $outOfStockCount;

        $lowStockItems = (clone $activeInventory)
            ->whereIn('availability', ['Hampir habis', 'Habis'])
            ->with('variant.product')
            ->orderBy('quantity')
            ->take(5)
            ->get();

        // 2. Data Penjualan & Tenggat Pre-Order (±3 Hari)
        // Pakai Schema::hasTable() agar aman hari ini & otomatis aktif begitu tabel orders/transactions ada!
        $totalRevenue = 0;
        $activeOrdersCount = 0;
        $upcomingDeadlines = collect();
        $hasOrderTables = Schema::hasTable('orders') && Schema::hasTable('transactions');

        // Siapkan label 7 hari terakhir untuk Line Chart Penjualan
        $salesLabels = [];
        $salesValues = [];
        $dailyTotals = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateKey = $date->format('Y-m-d');
            $salesLabels[] = $date->format('d M');
            $dailyTotals[$dateKey] = 0;
        }

        if ($hasOrderTables) {
            $totalRevenue = (float) DB::table('transactions')
                ->where('payment_status', 'paid')
                ->sum('gross_amount');

            $activeOrdersCount = DB::table('orders')
                ->whereIn('status', ['pending', 'on_progress'])
                ->count();

            $upcomingDeadlines = DB::table('orders')
                ->join('users', 'orders.user_id', '=', 'users.id')
                ->select(
                    'orders.id',
                    'orders.order_number',
                    'orders.status',
                    'orders.total_amount',
                    'orders.estimated_ready_date',
                    'users.name as customer_name'
                )
                ->whereIn('orders.status', ['pending', 'on_progress'])
                ->orderBy('orders.estimated_ready_date')
                ->limit(6)
                ->get();

            // Ambil transaksi paid 7 hari terakhir lalu kelompokkan per tanggal di PHP (aman untuk SQLite & MySQL)
            $recentPaid = DB::table('transactions')
                ->where('payment_status', 'paid')
                ->whereNotNull('paid_at')
                ->where('paid_at', '>=', Carbon::today()->subDays(6)->startOfDay())
                ->get(['paid_at', 'gross_amount']);

            foreach ($recentPaid as $trx) {
                $key = Carbon::parse($trx->paid_at)->format('Y-m-d');
                if (array_key_exists($key, $dailyTotals)) {
                    $dailyTotals[$key] += (float) $trx->gross_amount;
                }
            }
        }

        $salesValues = array_values($dailyTotals);

        return view('admin', [
            'title' => 'Admin Dashboard | Artus Catus',
            'totalProducts' => Product::count(),
            'totalVariants' => ProductVariant::count(),
            'totalCategories' => Category::count(),
            'totalUsers' => User::where('role', 'user')->count(),
            'totalTestimonials' => Testimonial::count(),
            'totalRevenue' => $totalRevenue,
            'activeOrdersCount' => $activeOrdersCount,
            'hasOrderTables' => $hasOrderTables,
            'upcomingDeadlines' => $upcomingDeadlines,
            'lowStockCount' => $lowStockCount,
            'lowStockItems' => $lowStockItems,
            'inventoryChartData' => [$availableStockCount, $lowStockOnlyCount, $outOfStockCount],
            'salesLabels' => $salesLabels,
            'salesValues' => $salesValues,
            'recentProducts' => Product::with(['category', 'primaryImage'])->orderByDesc('id')->take(5)->get(),
        ]);
    }
}