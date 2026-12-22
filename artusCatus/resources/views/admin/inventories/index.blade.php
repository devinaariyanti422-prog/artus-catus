@extends('layouts.mainlayout')
@section('title', 'Inventory Management | Artus Catus')
@section('content')

<div class="page-container">
    <section class="panel-header">
        <div>
            <span class="role-badge role-admin">ADMIN INVENTORY</span>
            <h1>Inventory &amp; Stock Control</h1>
            <p>Monitor material stock per product variant and restock low or out-of-stock items.</p>
        </div>

        <div class="panel-actions">
            <a href="{{ route('admin.products.index') }}" class="button-outline btn-sm">Manage Products</a>
            <a href="{{ route('admin.dashboard') }}" class="button-outline btn-sm">Back to Admin</a>
        </div>
    </section>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- Banner Peringatan Jika Ada Stok Menipis / Habis --}}
    @if (($stats['low'] + $stats['out']) > 0)
        <div style="background:#fef3c7;border:1px solid #f59e0b;color:#92400e;padding:0.9rem 1.1rem;border-radius:12px;margin-bottom:1.25rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
            <div>
                <strong>Low Stock Alert!</strong>
                Ada <strong>{{ $stats['out'] }}</strong> varian berstatus <strong>Habis</strong> dan
                <strong>{{ $stats['low'] }}</strong> varian <strong>Hampir habis</strong> yang perlu segera di-restock.
            </div>
            <a href="{{ route('admin.inventories.index', ['status' => 'alert']) }}" class="button-primary btn-sm">
                Show Low Stock Only
            </a>
        </div>
    @endif

    {{-- Kartu Ringkasan Statistik Stok --}}
    <section class="admin-stats-grid" style="margin-bottom: 1.5rem;">
        <div class="admin-stat-card">
            <h3>{{ $stats['total'] }}</h3>
            <p>Total Variants</p>
        </div>
        <div class="admin-stat-card">
            <h3 style="color:#166534;">{{ $stats['available'] }}</h3>
            <p>Tersedia</p>
        </div>
        <div class="admin-stat-card">
            <h3 style="color:#b45309;">{{ $stats['low'] }}</h3>
            <p>Hampir Habis</p>
        </div>
        <div class="admin-stat-card">
            <h3 style="color:#b91c1c;">{{ $stats['out'] }}</h3>
            <p>Habis</p>
        </div>
    </section>

    {{-- Filter Status + Search + Tabel Restock --}}
    <section class="table-card">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:1rem;">
            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                <a href="{{ route('admin.inventories.index', ['search' => $search]) }}"
                   class="{{ $status === '' ? 'button-primary' : 'button-outline' }} btn-sm">All ({{ $stats['total'] }})</a>
                <a href="{{ route('admin.inventories.index', ['status' => 'alert', 'search' => $search]) }}"
                   class="{{ $status === 'alert' ? 'button-primary' : 'button-outline' }} btn-sm">Perlu Restock ({{ $stats['low'] + $stats['out'] }})</a>
                <a href="{{ route('admin.inventories.index', ['status' => 'Habis', 'search' => $search]) }}"
                   class="{{ $status === 'Habis' ? 'button-primary' : 'button-outline' }} btn-sm">Habis ({{ $stats['out'] }})</a>
                <a href="{{ route('admin.inventories.index', ['status' => 'Hampir habis', 'search' => $search]) }}"
                   class="{{ $status === 'Hampir habis' ? 'button-primary' : 'button-outline' }} btn-sm">Hampir Habis ({{ $stats['low'] }})</a>
                <a href="{{ route('admin.inventories.index', ['status' => 'Tersedia', 'search' => $search]) }}"
                   class="{{ $status === 'Tersedia' ? 'button-primary' : 'button-outline' }} btn-sm">Tersedia ({{ $stats['available'] }})</a>
            </div>

            <form action="{{ route('admin.inventories.index') }}" method="GET" class="search-form" style="margin:0;">
                @if ($status)
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <input type="text" name="search" value="{{ $search }}" placeholder="Search product or SKU...">
                <button type="submit" class="button-primary btn-sm">Search</button>
                @if ($search || $status)
                    <a href="{{ route('admin.inventories.index') }}" class="button-outline btn-sm">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Product &amp; Variant</th>
                        <th>Status</th>
                        <th>Restock (Qty &amp; Min Stock)</th>
                        <th>Last Updated</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inventories as $inventory)
                        @php
                            $badgeStyle = match ($inventory->availability) {
                                'Habis' => 'background:#fee2e2;color:#991b1b;',
                                'Hampir habis' => 'background:#fef3c7;color:#92400e;',
                                default => 'background:#dcfce7;color:#166534;',
                            };
                        @endphp
                        <tr>
                            <td><code>{{ $inventory->variant?->sku ?? '-' }}</code></td>
                            <td>
                                <strong>{{ $inventory->name }}</strong>
                                @if ($inventory->variant?->product)
                                    <div class="table-subtext">
                                        <a href="{{ route('admin.products.variants.index', $inventory->variant->product) }}">Manage variants &rarr;</a>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span style="{{ $badgeStyle }}padding:3px 10px;border-radius:99px;font-size:0.78rem;font-weight:700;white-space:nowrap;">
                                    {{ $inventory->availability }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('admin.inventories.update', $inventory) }}" method="POST"
                                      style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
                                    @csrf
                                    @method('PATCH')
                                    <label style="font-size:0.78rem;color:#475569;">
                                        Qty:
                                        <input type="number" name="quantity" value="{{ $inventory->quantity }}" min="0" required
                                               style="width:72px;padding:0.35rem 0.5rem;border:1px solid #cbd5e1;border-radius:6px;">
                                    </label>
                                    <label style="font-size:0.78rem;color:#475569;">
                                        Min:
                                        <input type="number" name="min_stock" value="{{ $inventory->min_stock }}" min="0" required
                                               style="width:64px;padding:0.35rem 0.5rem;border:1px solid #cbd5e1;border-radius:6px;">
                                    </label>
                                    <button type="submit" class="btn-table btn-edit">Update</button>
                                </form>
                            </td>
                            <td class="text-muted" style="font-size:0.82rem;">
                                {{ $inventory->updated_at?->diffForHumans() ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No inventory records match this filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $inventories->links() }}
        </div>
    </section>
</div>
@endsection