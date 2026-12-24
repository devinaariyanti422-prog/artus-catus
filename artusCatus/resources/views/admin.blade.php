@extends('layouts.mainlayout')
@section('title', $title)
@section('content')

<div class="page-container">
    <section class="panel-header">
        <div>
            <span class="role-badge role-admin">ADMIN DASHBOARD</span>
            <h1>Admin Panel</h1>
            <p>Overview of Artus Catus sales, ±3-day pre-order deadlines, catalog, and inventory alerts.</p>
        </div>

        <div class="panel-actions">
            <a href="{{ route('admin.products.index') }}" class="button-primary btn-sm">Manage Products</a>
            <a href="{{ route('admin.products.create') }}" class="button-outline btn-sm">+ Add Product</a>
            <a href="{{ route('admin.variant-options.index') }}" class="button-outline btn-sm">Variant Options</a>
            <a href="{{ route('admin.inventories.index') }}" class="button-outline btn-sm">
                Inventory @if ($lowStockCount > 0) ({{ $lowStockCount }} Alert) @endif
            </a>
        </div>
    </section>

    {{-- 1. KARTU RINGKASAN KPI --}}
    <section class="admin-stats-grid" style="margin-bottom: 1.5rem;">
        <div class="admin-stat-card">
            <h3>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            <p>Paid Sales Revenue</p>
        </div>
        <div class="admin-stat-card">
            <h3>{{ $activeOrdersCount }}</h3>
            <p>Active Pre-Orders</p>
        </div>
        <div class="admin-stat-card">
            <h3>{{ $totalProducts }}</h3>
            <p>Products ({{ $totalVariants }} Variants)</p>
        </div>
        <div class="admin-stat-card">
            <h3 style="color: {{ $lowStockCount > 0 ? '#b45309' : '#166534' }};">{{ $lowStockCount }}</h3>
            <p>Low / Out of Stock Alerts</p>
        </div>
    </section>

    {{-- 2. DUA GRAFIK CHART.JS BERDAMPINGAN --}}
    <section style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:1.25rem; margin-bottom:1.5rem;">
        <div class="table-card" style="margin-bottom:0;">
            <div class="table-card-header">
                <h2>Sales Trend (Last 7 Days)</h2>
                @if (! $hasOrderTables)
                    <span class="text-muted" style="font-size:0.78rem;">Waiting for Orders module</span>
                @endif
            </div>
            <div style="position:relative; height:250px;">
                <canvas id="salesTrendChart"></canvas>
            </div>
        </div>

        <div class="table-card" style="margin-bottom:0;">
            <div class="table-card-header">
                <h2>Inventory Stock Status</h2>
                <a href="{{ route('admin.inventories.index') }}" class="product-detail-link">Manage &rarr;</a>
            </div>
            <div style="position:relative; height:250px;">
                <canvas id="inventoryStatusChart"></canvas>
            </div>
        </div>
    </section>

    {{-- 3. DAFTAR TENGGAT PRE-ORDER (±3 HARI) --}}
    <section class="table-card" style="margin-bottom: 1.5rem; border-left: 4px solid #2563eb;">
        <div class="table-card-header">
            <h2>Upcoming Pre-Order Deadlines (±3 Days)</h2>
            <span class="text-muted" style="font-size:0.85rem;">Sorted by nearest ready date</span>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Estimated Ready</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($upcomingDeadlines as $order)
                        @php
                            $readyDate = \Carbon\Carbon::parse($order->estimated_ready_date);
                            $daysLeft = (int) \Carbon\Carbon::today()->diffInDays($readyDate, false);
                        @endphp
                        <tr>
                            <td><code>{{ $order->order_number }}</code></td>
                            <td><strong>{{ $order->customer_name }}</strong></td>
                            <td>
                                {{ $readyDate->format('d M Y') }}
                                <div class="table-subtext">
                                    @if ($daysLeft < 0)
                                        <span style="color:#b91c1c;font-weight:700;">Overdue {{ abs($daysLeft) }} day(s)</span>
                                    @elseif ($daysLeft === 0)
                                        <span style="color:#b45309;font-weight:700;">Due Today</span>
                                    @else
                                        <span>H-{{ $daysLeft }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td>
                                <span style="background:#dbeafe;color:#1e40af;padding:2px 8px;border-radius:99px;font-size:0.75rem;font-weight:700;">
                                    {{ strtoupper(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted">No active pre-orders yet. Paid pre-orders will appear here automatically.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- 4. WIDGET PERINGATAN STOK MENIPIS --}}
    @if ($lowStockItems->isNotEmpty())
        <section class="table-card" style="margin-bottom: 1.5rem; border-left: 4px solid #f59e0b;">
            <div class="table-card-header">
                <h2>Low Stock Alerts ({{ $lowStockCount }})</h2>
                <a href="{{ route('admin.inventories.index', ['status' => 'alert']) }}" class="product-detail-link">
                    Restock in Inventory &rarr;
                </a>
            </div>

            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Product &amp; Variant</th>
                            <th>Stock Left</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lowStockItems as $item)
                            <tr>
                                <td><code>{{ $item->variant?->sku ?? '-' }}</code></td>
                                <td><strong>{{ $item->name }}</strong></td>
                                <td>{{ $item->quantity }} (min {{ $item->min_stock }})</td>
                                <td>
                                    @if ($item->availability === 'Habis')
                                        <span style="background:#fee2e2;color:#991b1b;padding:2px 8px;border-radius:99px;font-size:0.75rem;font-weight:700;">Habis</span>
                                    @else
                                        <span style="background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:99px;font-size:0.75rem;font-weight:700;">Hampir habis</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    {{-- 5. PRODUK TERBARU --}}
    <section class="table-card">
        <div class="table-card-header">
            <h2>Latest Products</h2>
            <a href="{{ route('admin.products.index') }}" class="product-detail-link">View All Products &rarr;</a>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Base Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentProducts as $product)
                        @php
                            $thumb = $product->primaryImage?->image_url ?? $product->image;
                        @endphp
                        <tr>
                            <td>
                                @if ($thumb)
                                    <img src="{{ asset('storage/' . $thumb) }}" alt="{{ $product->name }}" class="table-thumb">
                                @endif
                            </td>
                            <td><strong>{{ $product->name }}</strong></td>
                            <td>{{ $product->category?->name ?? '-' }}</td>
                            <td>Rp {{ number_format($product->base_price, 0, ',', '.') }}</td>
                            <td class="table-actions">
                                <a href="{{ route('catalog.show', $product->id) }}" class="btn-table">View</a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn-table btn-edit">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No products yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- CDN Chart.js + Inisialisasi 2 Grafik --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') {
            return;
        }

        // Grafik 1: Line Chart Tren Penjualan 7 Hari Terakhir
        const salesCtx = document.getElementById('salesTrendChart');
        if (salesCtx) {
            new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: @json($salesLabels),
                    datasets: [{
                        label: 'Paid Sales (Rp)',
                        data: @json($salesValues),
                        borderColor: '#1e3a5f',
                        backgroundColor: 'rgba(59, 130, 246, 0.15)',
                        fill: true,
                        tension: 0.3,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        // Grafik 2: Doughnut Chart Status Stok Inventory
        const invCtx = document.getElementById('inventoryStatusChart');
        if (invCtx) {
            new Chart(invCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Tersedia', 'Hampir habis', 'Habis'],
                    datasets: [{
                        data: @json($inventoryChartData),
                        backgroundColor: ['#22c55e', '#f59e0b', '#ef4444'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        }
    });
</script>
@endsection