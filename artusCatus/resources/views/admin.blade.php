@extends('layouts.mainlayout')
@section('title', $title)
@section('content')

<div class="page-container">
    <section class="panel-header">
        <div>
            <span class="role-badge role-admin">ADMIN ONLY</span>
            <h1>Admin Panel</h1>
            <p>Manage Artus Catus handmade products, images, and catalog data.</p>
        </div>

        <div class="panel-actions">
            <a href="{{ route('admin.products.index') }}" class="button-primary btn-sm">Manage Products</a>
            <a href="{{ route('admin.products.create') }}" class="button-outline btn-sm">+ Add Product</a>
            <a href="{{ route('admin.variant-options.index') }}" class="button-outline btn-sm">Variant Options</a>
        </div>
    </section>

    <section class="admin-stats-grid">
        <div class="admin-stat-card">
            <h3>{{ $totalProducts }}</h3>
            <p>Total Products</p>
        </div>
        <div class="admin-stat-card">
            <h3>{{ $totalCategories }}</h3>
            <p>Categories</p>
        </div>
        <div class="admin-stat-card">
            <h3>{{ $totalUsers }}</h3>
            <p>Registered Users</p>
        </div>
        <div class="admin-stat-card">
            <h3>{{ $totalTestimonials }}</h3>
            <p>Testimonials</p>
        </div>
    </section>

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
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentProducts as $product)
                        <tr>
                            <td>
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="table-thumb">
                                @endif
                            </td>
                            <td><strong>{{ $product->name }}</strong></td>
                            <td>{{ $product->category?->name ?? '-' }}</td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="table-actions">
                                <a href="/catalog/{{ $product->id }}" class="btn-table">View</a>
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-table btn-edit">Edit</a>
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
@endsection
