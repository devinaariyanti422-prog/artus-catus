@extends('layouts.mainlayout')
@section('title', 'Manage Products | Artus Catus')
@section('content')

<div class="page-container">
    <section class="panel-header">
        <div>
            <span class="role-badge role-admin">ADMIN CRUD</span>
            <h1>Manage Products</h1>
            <p>Search, add, update, or delete Artus Catus products and multi-photo galleries.</p>
        </div>

        <div class="panel-actions">
            <a href="{{ route('admin.products.create') }}" class="button-primary btn-sm">+ Add New Product</a>
            <a href="{{ route('admin.dashboard') }}" class="button-outline btn-sm">Back to Admin</a>
        </div>
    </section>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <section class="table-card">
        <form action="{{ route('admin.products.index') }}" method="GET" class="search-form mb-table">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search product name...">
            <button type="submit" class="button-primary btn-sm">Search</button>
            @if (request('search'))
                <a href="{{ route('admin.products.index') }}" class="button-outline btn-sm">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Base Price &amp; Est.</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        @php
                            $thumb = $product->primaryImage?->image_url ?? $product->image;
                        @endphp
                        <tr>
                            <td>#{{ $product->id }}</td>
                            <td>
                                @if ($thumb)
                                    <img src="{{ asset('storage/' . $thumb) }}" alt="{{ $product->name }}" class="table-thumb">
                                @else
                                    <span class="text-muted">No image</span>
                                @endif
                                <div class="table-subtext">{{ $product->images_count }} photo(s)</div>
                            </td>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                <div class="table-subtext">{{ \Illuminate\Support\Str::limit($product->description, 55) }}</div>
                                <div class="table-subtext">{{ $product->variants_count }} variant(s)</div>
                            </td>
                            <td>{{ $product->category?->name ?? '-' }}</td>
                            <td>
                                <strong>Rp {{ number_format($product->base_price, 0, ',', '.') }}</strong>
                                <div class="table-subtext">PO ±{{ $product->estimated_days }} days</div>
                            </td>
                            <td>
                                @if ($product->is_available)
                                    <span style="background:#dcfce7;color:#166534;padding:3px 8px;border-radius:99px;font-size:0.78rem;font-weight:600;">Available</span>
                                @else
                                    <span style="background:#fee2e2;color:#991b1b;padding:3px 8px;border-radius:99px;font-size:0.78rem;font-weight:600;">Hidden</span>
                                @endif
                            </td>
                            <td class="table-actions">
                                <a href="{{ route('catalog.show', $product->id) }}" class="btn-table">View</a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn-table btn-edit">Edit</a>
                                <a href="{{ route('admin.products.variants.index', $product) }}" class="btn-table">Variants ({{ $product->variants_count }})</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product and all its gallery images?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-table btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $products->links() }}
        </div>
    </section>
</div>
@endsection