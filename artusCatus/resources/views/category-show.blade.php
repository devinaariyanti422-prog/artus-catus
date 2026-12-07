@extends('layouts.mainlayout')
@section('title', $title)
@section('content')

<div class="catalog-page">
    <section class="catalog-header">
        <h1>Category: {{ $category->name }}</h1>
        <p>{{ $category->description }}</p>
    </section>

    <section class="products-section">
        <div class="catalog-toolbar">
            <form action="/categories/{{ $category->slug }}" method="GET" class="search-form">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search in {{ $category->name }}...">
                <button type="submit" class="button-primary btn-sm">Search</button>
                @if (request('search'))
                    <a href="/categories/{{ $category->slug }}" class="button-outline btn-sm">Reset</a>
                @endif
            </form>

            <div class="category-pills">
                <a href="/catalog" class="category-pill">All Products</a>
                @foreach ($categories as $cat)
                    <a href="/categories/{{ $cat->slug }}"
                       class="category-pill {{ $cat->id === $category->id ? 'active' : '' }}">
                        {{ $cat->name }} ({{ $cat->catalogs_count }})
                    </a>
                @endforeach
            </div>
        </div>

        <div class="products-grid">
            @forelse ($products as $product)
                <div class="product-card">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @endif
                    <div class="product-info">
                        <span class="product-category-badge">{{ $category->name }}</span>
                        <h3>
                            <a href="/catalog/{{ $product->id }}" class="product-title-link">
                                {{ $product->name }}
                            </a>
                        </h3>
                        <p>{{ \Illuminate\Support\Str::limit($product->description, 100) }}</p>
                        <h3 class="product-price">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </h3>
                        <a href="/catalog/{{ $product->id }}" class="product-detail-link">View Detail &rarr;</a>
                    </div>
                </div>
            @empty
                <p class="empty-state">No products in this category yet.</p>
            @endforelse
        </div>

        <div class="pagination-wrapper">
            {{ $products->links() }}
        </div>
    </section>
</div>
@endsection
