@extends('layouts.mainlayout')
@section('title', 'Add Product | Artus Catus')
@section('content')

<div class="page-container narrow-container">
    <div class="breadcrumb">
        <a href="{{ route('admin.products.index') }}">&larr; Back to Manage Products</a>
    </div>

    <section class="form-card">
        <h1>Add New Product</h1>
        <p class="form-subtitle">Fill in product details and upload one or more product gallery photos.</p>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="styled-form">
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
                <label for="base_price">Base Price (Rp)</label>
                <input type="number" id="base_price" name="base_price" value="{{ old('base_price') }}" min="0" step="500" placeholder="55000" required>
                @error('base_price') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="estimated_days">Pre-Order Estimation (Days)</label>
                <input type="number" id="estimated_days" name="estimated_days" value="{{ old('estimated_days', 3) }}" min="1" max="30" required>
                <small class="form-hint">Default handmade crafting time is ±3 days.</small>
                @error('estimated_days') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" placeholder="Describe the handmade creation..." required>{{ old('description') }}</textarea>
                @error('description') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="is_available" value="1" {{ old('is_available', true) ? 'checked' : '' }} style="width:auto;">
                    <span>Available in public catalog</span>
                </label>
            </div>

            <div class="form-group">
                <label for="images">Product Gallery Images (bisa pilih lebih dari 1 foto, max 2MB/foto)</label>
                <input type="file" id="images" name="images[]" accept="image/*" multiple required>
                <small class="form-hint">Foto pertama yang dipilih otomatis menjadi Foto Utama (Primary). Tahan Ctrl/Shift saat memilih banyak foto.</small>
                @error('images') <p class="form-error">{{ $message }}</p> @enderror
                @error('images.*') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="button-primary">Save Product</button>
                <a href="{{ route('admin.products.index') }}" class="button-outline">Cancel</a>
            </div>
        </form>
    </section>
</div>
@endsection