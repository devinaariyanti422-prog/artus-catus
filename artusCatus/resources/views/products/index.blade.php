@extends('layouts.mainlayout')
@section('title', 'Manage Products | Artus Catus')
@section('content')

<div class="page-container">
    <section class="panel-header">
        <div>
            <span class="role-badge role-admin">ADMIN CRUD</span>
            <h1>Manage Products</h1>
            <p>Search, add, update, or delete Artus Catus products and product images.</p>
        </div>

        <div class="panel-actions">
            <a href="/products/create" class="button-primary btn-sm">+ Add New Product</a>
            <a href="/admin" class="button-outline btn-sm">Back to Admin</a>
        </div>
    </section>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <section class="table-card">
        <form action="/products" method="GET" class="search-form mb-table">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search product name...">
            <button type="submit" class="button-primary btn-sm">Search</button>
            @if (request('search'))
                <a href="/products" class="button-outline btn-sm">Reset</a>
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
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>#{{ $product->id }}</td>
                            <td>
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="table-thumb">
                                @else
                                    <span class="text-muted">No image</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                <div class="table-subtext">{{ \Illuminate\Support\Str::limit($product->description, 60) }}</div>
                            </td>
                            <td>{{ $product->category?->name ?? '-' }}</td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="table-actions">
                                <a href="/catalog/{{ $product->id }}" class="btn-table">View</a>
                                <a href="/products/{{ $product->id }}/edit" class="btn-table btn-edit">Edit</a>
                                <form action="/products/{{ $product->id }}" method="POST" onsubmit="return confirm('Delete this product and its image?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-table btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">No products found.</td>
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
