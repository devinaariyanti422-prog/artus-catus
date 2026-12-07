@extends('layouts.mainlayout')
@section('title', $title)
@section('content')

<div class="page-container">
    <div class="breadcrumb">
        <a href="/catalog">&larr; Back to Catalog</a>
        @if ($product->category)
            <span>/</span>
            <a href="/categories/{{ $product->category->slug }}">{{ $product->category->name }}</a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <section class="product-detail-card">
        <div class="product-detail-image">
            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
            @endif
        </div>

        <div class="product-detail-info">
            @if ($product->category)
                <a href="/categories/{{ $product->category->slug }}" class="product-category-badge">
                    {{ $product->category->name }}
                </a>
            @endif

            <h1>{{ $product->name }}</h1>
            <p class="product-detail-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p class="product-detail-description">{{ $product->description }}</p>

            <div class="detail-actions">
                <a href="/contact" class="button-primary">Order via Contact</a>
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="/products/{{ $product->id }}/edit" class="button-outline">Edit Product</a>
                    @endif
                @endauth
            </div>
        </div>
    </section>

    <section class="detail-reviews-section">
        <h2>Customer Reviews ({{ $product->testimonials->count() }})</h2>

        <div class="reviews-grid">
            @forelse ($product->testimonials as $review)
                <div class="review-item">
                    <div class="testimonial-rating">
                        @for ($i = 0; $i < $review->rating; $i++)
                            <span>⭐</span>
                        @endfor
                    </div>
                    <p>"{{ $review->message }}"</p>
                    <h4>{{ $review->user?->name ?? $review->name }}</h4>
                </div>
            @empty
                <p class="text-muted">No reviews for this product yet.</p>
            @endforelse
        </div>

        @auth
            @if (auth()->user()->role === 'user')
                <div class="form-card mt-section">
                    <h3>Write a Review for {{ $product->name }}</h3>
                    <form action="/testimonials" method="POST" class="styled-form">
                        @csrf
                        <input type="hidden" name="catalog_id" value="{{ $product->id }}">

                        <div class="form-group">
                            <label for="rating">Rating</label>
                            <select name="rating" id="rating">
                                @for ($r = 5; $r >= 1; $r--)
                                    <option value="{{ $r }}" {{ old('rating', 5) == $r ? 'selected' : '' }}>
                                        {{ $r }} Star{{ $r > 1 ? 's' : '' }}
                                    </option>
                                @endfor
                            </select>
                            @error('rating') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="form-group">
                            <label for="message">Your Review</label>
                            <textarea name="message" id="message" rows="3" placeholder="Share your thoughts about this handmade item...">{{ old('message') }}</textarea>
                            @error('message') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit" class="button-primary">Submit Review</button>
                    </form>
                </div>
            @endif
        @endauth

        @guest
            <div class="info-banner mt-section">
                Want to leave a review? <a href="/login">Login here</a> first.
            </div>
        @endguest
    </section>
</div>
@endsection
