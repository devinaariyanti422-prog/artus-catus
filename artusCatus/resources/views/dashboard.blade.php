@extends('layouts.mainlayout')
@section('title', $title)
@section('content')

<div class="page-container">
    <section class="panel-header">
        <div>
            @auth
                <span class="role-badge role-{{ auth()->user()->role }}">{{ strtoupper(auth()->user()->role) }}</span>
                <h1>Welcome, {{ auth()->user()->name }}</h1>
                <p>Logged in as <strong>{{ auth()->user()->email }}</strong></p>
            @endauth
        </div>

        <div class="panel-actions">
            @if (auth()->user()->role === 'admin')
                <a href="/admin" class="button-primary btn-sm">Admin Panel</a>
                <a href="/products" class="button-outline btn-sm">Manage Products</a>
            @endif

            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="button-danger btn-sm">Logout</button>
            </form>
        </div>
    </section>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="dashboard-grid">
        {{-- Insert Form + Validation untuk Testimonial (User & Admin) --}}
        <section class="form-card">
            <h2>Write a Product Review</h2>
            <p class="form-subtitle">Share your experience with an Artus Catus product.</p>

            <form action="/testimonials" method="POST" class="styled-form">
                @csrf

                <div class="form-group">
                    <label for="catalog_id">Choose Product</label>
                    <select name="catalog_id" id="catalog_id" required>
                        <option value="">-- Select a product --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" {{ old('catalog_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('catalog_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="rating">Rating</label>
                    <select name="rating" id="rating" required>
                        @for ($r = 5; $r >= 1; $r--)
                            <option value="{{ $r }}" {{ old('rating', 5) == $r ? 'selected' : '' }}>
                                {{ $r }} Star{{ $r > 1 ? 's' : '' }}
                            </option>
                        @endfor
                    </select>
                    @error('rating') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="message">Review Message</label>
                    <textarea name="message" id="message" rows="4" placeholder="Tell us what you love about this product..." required>{{ old('message') }}</textarea>
                    @error('message') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="button-primary">Submit Review</button>
            </form>
        </section>

        {{-- Daftar review milik user (ORM Relationship: User hasMany Testimonial) --}}
        <section class="form-card">
            <h2>My Reviews ({{ $myTestimonials->count() }})</h2>
            <p class="form-subtitle">Reviews you have submitted on Artus Catus.</p>

            @forelse ($myTestimonials as $review)
                <div class="my-review-item">
                    <div class="my-review-top">
                        <strong>{{ $review->catalog?->name ?? 'General Review' }}</strong>
                        <span class="testimonial-rating">
                            @for ($i = 0; $i < $review->rating; $i++)
                                ⭐
                            @endfor
                        </span>
                    </div>
                    <p>"{{ $review->message }}"</p>
                </div>
            @empty
                <p class="text-muted">You haven't submitted any reviews yet. Use the form beside to write your first review!</p>
            @endforelse
        </section>
    </div>
</div>
@endsection
