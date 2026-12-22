<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        // Base query: hanya tampilkan stok dari varian yang masih aktif (belum di-soft-delete)
        $baseQuery = Inventory::whereHas('variant');

        // Hitung ringkasan untuk kartu statistik di atas
        $stats = [
            'total' => (clone $baseQuery)->count(),
            'available' => (clone $baseQuery)->where('availability', 'Tersedia')->count(),
            'low' => (clone $baseQuery)->where('availability', 'Hampir habis')->count(),
            'out' => (clone $baseQuery)->where('availability', 'Habis')->count(),
        ];

        $query = Inventory::whereHas('variant')
            ->with(['variant.product']);

        // Filter berdasarkan status ketersediaan
        if ($status === 'alert') {
            $query->whereIn('availability', ['Hampir habis', 'Habis']);
        } elseif (in_array($status, ['Tersedia', 'Hampir habis', 'Habis'], true)) {
            $query->where('availability', $status);
        }

        // Filter pencarian berdasarkan nama stok atau kode SKU varian
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhereHas('variant', function ($v) use ($search) {
                        $v->where('sku', 'like', '%' . $search . '%');
                    });
            });
        }

        // Urutkan agar stok Habis & Hampir habis muncul paling atas (prioritas restock)
        $inventories = $query
            ->orderByRaw("CASE availability WHEN 'Habis' THEN 1 WHEN 'Hampir habis' THEN 2 ELSE 3 END")
            ->orderBy('quantity')
            ->paginate(10)
            ->withQueryString();

        return view('admin.inventories.index', compact('inventories', 'stats', 'search', 'status'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:0|max:100000',
            'min_stock' => 'required|integer|min:0|max:10000',
        ]);

        $inventory->quantity = $data['quantity'];
        $inventory->min_stock = $data['min_stock'];
        $inventory->syncAvailability();

        return back()->with(
            'success',
            'Stock for "' . $inventory->name . '" updated to ' . $inventory->quantity . ' (' . $inventory->availability . ').'
        );
    }
}