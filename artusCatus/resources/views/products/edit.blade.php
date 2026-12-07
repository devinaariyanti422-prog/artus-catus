@extends('layouts.mainlayout')
@section('title', 'Edit Product | Artus Catus')
@section('content')

<div class="page-container narrow-container">
    <div class="breadcrumb">
        <a href="/products">&larr; Back to Manage Products</a>
    </div>

    <section class="form-card">
        <h1>Edit Product</h1>
        <p class="form-subtitle">Update product information or replace its image.</p>

        <form action="/products/{{ $product->id }}" method="POST" enctype="multipart/form-data" class="styled-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                @error('name') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Choose Category --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="price">Price (Rp)</label>
                <input type="number" id="price" name="price" value="{{ old('price', (int) $product->price) }}" min="0" step="500" required>
                @error('price') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" required>{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label>Current Image</label>
                @if ($product->image)
                    <div class="current-image-preview">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="150">
                    </div>
                @else
                    <p class="text-muted">No image uploaded yet.</p>
                @endif
            </div>

            <div class="form-group">
                <label for="image">Replace Image (optional, max 2MB)</label>
                <input type="file" id="image" name="image" accept="image/*">
                <small class="form-hint">Leave empty to keep the existing image.</small>
                @error('image') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="button-primary">Update Product</button>
                <a href="/products" class="button-outline">Cancel</a>
            </div>
        </form>
    </section>
</div>
@endsection
