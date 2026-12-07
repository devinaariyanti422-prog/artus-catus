@extends('layouts.mainlayout')
@section('title', 'Add Product | Artus Catus')
@section('content')

<div class="page-container narrow-container">
    <div class="breadcrumb">
        <a href="/products">&larr; Back to Manage Products</a>
    </div>

    <section class="form-card">
        <h1>Add New Product</h1>
        <p class="form-subtitle">Fill in product details and upload a product image.</p>

        <form action="/products" method="POST" enctype="multipart/form-data" class="styled-form">
            @csrf

            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Ocean Pearl Bracelet" required>
                @error('name') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Choose Category --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="price">Price (Rp)</label>
                <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" step="500" placeholder="55000" required>
                @error('price') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" placeholder="Describe the handmade creation..." required>{{ old('description') }}</textarea>
                @error('description') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="image">Product Image (max 2MB)</label>
                <input type="file" id="image" name="image" accept="image/*" required>
                @error('image') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="button-primary">Save Product</button>
                <a href="/products" class="button-outline">Cancel</a>
            </div>
        </form>
    </section>
</div>
@endsection
