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
        @php
            // Kumpulkan semua URL foto dari tabel product_images
            $galleryImages = $product->images
                ->map(fn ($img) => asset('storage/' . $img->image_url))
                ->values()
                ->all();

            // Fallback: kalau belum ada di product_images, pakai kolom lama $product->image
            if (empty($galleryImages) && $product->image) {
                $galleryImages = [asset('storage/' . $product->image)];
            }
        @endphp

        <div class="product-detail-image">
            @if (! empty($galleryImages))
                {{-- Area Foto Utama + Tombol Slide --}}
                <div style="position: relative; width: 100%; overflow: hidden; border-radius: 14px;">
                    <img id="slider-main-image"
                         src="{{ $galleryImages[0] }}"
                         alt="{{ $product->name }}"
                         style="width: 100%; height: 360px; object-fit: cover; display: block; border-radius: 14px;">

                    @if (count($galleryImages) > 1)
                        <button type="button" id="slider-prev" aria-label="Previous photo"
                                style="position:absolute; left:10px; top:50%; transform:translateY(-50%); background:rgba(22,50,79,0.75); color:#fff; border:none; width:36px; height:36px; border-radius:50%; font-size:20px; cursor:pointer; display:flex; align-items:center; justify-content:center;">
                            &#8249;
                        </button>

                        <button type="button" id="slider-next" aria-label="Next photo"
                                style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:rgba(22,50,79,0.75); color:#fff; border:none; width:36px; height:36px; border-radius:50%; font-size:20px; cursor:pointer; display:flex; align-items:center; justify-content:center;">
                            &#8250;
                        </button>

                        <span id="slider-counter"
                              style="position:absolute; bottom:10px; right:12px; background:rgba(15,23,42,0.72); color:#fff; padding:3px 10px; border-radius:99px; font-size:0.78rem; font-weight:600;">
                            1 / {{ count($galleryImages) }}
                        </span>
                    @endif
                </div>

                {{-- Deretan Thumbnail di Bawah (hanya muncul jika foto lebih dari 1) --}}
                @if (count($galleryImages) > 1)
                    <div style="display:flex; gap:8px; margin-top:10px; flex-wrap:wrap;">
                        @foreach ($galleryImages as $idx => $imgUrl)
                            <button type="button"
                                    class="slider-thumb"
                                    data-index="{{ $idx }}"
                                    style="padding:0; border:2px solid {{ $idx === 0 ? '#1e3a5f' : 'transparent' }}; border-radius:8px; overflow:hidden; cursor:pointer; background:none;">
                                <img src="{{ $imgUrl }}"
                                     alt="{{ $product->name }} photo {{ $idx + 1 }}"
                                     style="width:64px; height:64px; object-fit:cover; display:block;">
                            </button>
                        @endforeach
                    </div>
                @endif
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
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="button-outline">Edit Product</a>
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

@if (count($galleryImages) > 1)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const slides = @json($galleryImages);
        let currentIndex = 0;

        const mainImg = document.getElementById('slider-main-image');
        const counter = document.getElementById('slider-counter');
        const prevBtn = document.getElementById('slider-prev');
        const nextBtn = document.getElementById('slider-next');
        const thumbs = document.querySelectorAll('.slider-thumb');

        function showSlide(index) {
            currentIndex = (index + slides.length) % slides.length;
            mainImg.src = slides[currentIndex];
            counter.textContent = (currentIndex + 1) + ' / ' + slides.length;

            thumbs.forEach(function (thumb, i) {
                thumb.style.borderColor = (i === currentIndex) ? '#1e3a5f' : 'transparent';
            });
        }

        prevBtn.addEventListener('click', function () {
            showSlide(currentIndex - 1);
        });

        nextBtn.addEventListener('click', function () {
            showSlide(currentIndex + 1);
        });

        thumbs.forEach(function (thumb) {
            thumb.addEventListener('click', function () {
                showSlide(Number(thumb.dataset.index));
            });
        });
    });
</script>
@endif

@endsection
