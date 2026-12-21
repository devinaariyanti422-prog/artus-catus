@extends('layouts.mainlayout')
@section('title', $title)
@section('content')

<div class="catalog-page">
    <section class="catalog-header">
        <h1>{{ $pagetitle }}</h1>
        <p>{{ $subtitle }}</p>
    </section>

    <section class="products-section">
        {{-- Search & Category Filter --}}
        <div class="catalog-toolbar">
            <form action="/catalog" method="GET" class="search-form">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search handmade products...">
                <button type="submit" class="button-primary btn-sm">Search</button>
                @if (request('search'))
                    <a href="/catalog" class="button-outline btn-sm">Reset</a>
                @endif
            </form>

            <div class="category-pills">
                <a href="/catalog" class="category-pill active">All Products</a>
                @foreach ($categories as $category)
                    <a href="/categories/{{ $category->slug }}" class="category-pill">
                        {{ $category->name }} ({{ $category->catalogs_count }})
                    </a>
                @endforeach
            </div>
        </div>

        <div class="products-grid">
            @forelse ($products as $product)
                <div class="product-card">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}">
                    @endif
                    <div class="product-info">
                        @if ($product->category)
                            <a href="/categories/{{ $product->category->slug }}" class="product-category-badge">
                                {{ $product->category->name }}
                            </a>
                        @endif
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
                <p class="empty-state">No products found matching your search.</p>
            @endforelse
        </div>

        <div class="pagination-wrapper">
            {{ $products->links() }}
        </div>
    </section>

    <section class="testimonial-section">
        <h2>What Our Customers Say</h2>
        <div class="testimonial-list">
            @foreach ($testimonials as $testimonial)
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        @for ($i = 0; $i < $testimonial->rating; $i++)
                            <span>⭐</span>
                        @endfor
                    </div>
                    <p>{{ $testimonial->message }}</p>
                    <h3>{{ $testimonial->name }}</h3>
                    @if ($testimonial->catalog)
                        <small class="testimonial-product">Product: {{ $testimonial->catalog->name }}</small>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection

