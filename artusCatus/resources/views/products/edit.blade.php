@extends('layouts.mainlayout')
@section('title', 'Edit Product | Artus Catus')
@section('content')

<div class="page-container narrow-container">
    <div class="breadcrumb">
        <a href="{{ route('admin.products.index') }}">&larr; Back to Manage Products</a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- BAGIAN 1: FORM EDIT DATA PRODUK & TAMBAH FOTO BARU --}}
    <section class="form-card" style="margin-bottom: 1.5rem;">
        <h1>Edit Product</h1>
        <p class="form-subtitle">Update product details or upload additional gallery images.</p>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="styled-form">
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
                <label for="base_price">Base Price (Rp)</label>
                <input type="number" id="base_price" name="base_price" value="{{ old('base_price', (int) $product->base_price) }}" min="0" step="500" required>
                @error('base_price') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="estimated_days">Pre-Order Estimation (Days)</label>
                <input type="number" id="estimated_days" name="estimated_days" value="{{ old('estimated_days', $product->estimated_days) }}" min="1" max="30" required>
                @error('estimated_days') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" required>{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="is_available" value="1" {{ old('is_available', $product->is_available) ? 'checked' : '' }} style="width:auto;">
                    <span>Available in public catalog</span>
                </label>
            </div>

            <div class="form-group">
                <label for="images">Add More Gallery Images (optional, max 2MB/foto)</label>
                <input type="file" id="images" name="images[]" accept="image/*" multiple>
                <small class="form-hint">Foto baru akan ditambahkan ke galeri tanpa menghapus foto lama.</small>
                @error('images') <p class="form-error">{{ $message }}</p> @enderror
                @error('images.*') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="button-primary">Update Product</button>
                <a href="{{ route('admin.products.index') }}" class="button-outline">Cancel</a>
            </div>
        </form>
    </section>

    {{-- BAGIAN 2: KELOLA GALERI FOTO (DITARUH DI LUAR FORM EDIT AGAR TIDAK NESTED FORM) --}}
    <section class="form-card">
        <h2 style="margin-bottom: 0.25rem;">Product Gallery ({{ $product->images->count() }} Photo)</h2>
        <p class="form-subtitle">Choose which photo appears as the main thumbnail or remove unused photos.</p>

        @if ($product->images->isEmpty())
            <p class="text-muted">No gallery images uploaded yet.</p>
        @else
            <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(170px, 1fr));gap:1rem;">
                @foreach ($product->images as $img)
                    <div style="border:1px solid #cbd5e1;border-radius:10px;padding:0.75rem;background:#fff;text-align:center;">
                        <img src="{{ asset('storage/' . $img->image_url) }}" alt="{{ $product->name }}"
                             style="width:100%;height:130px;object-fit:cover;border-radius:8px;margin-bottom:0.5rem;">

                        @if ($img->is_primary)
                            <div style="margin-bottom:0.5rem;">
                                <span style="background:#dbeafe;color:#1e40af;padding:2px 8px;border-radius:99px;font-size:0.75rem;font-weight:700;">Primary Photo</span>
                            </div>
                        @else
                            <form action="{{ route('admin.products.images.primary', [$product, $img]) }}" method="POST" style="margin-bottom:0.4rem;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-table btn-edit" style="width:100%;">Set as Primary</button>
                            </form>
                        @endif

                        <form action="{{ route('admin.products.images.destroy', [$product, $img]) }}" method="POST"
                              onsubmit="return confirm('Delete this photo?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-table btn-delete" style="width:100%;">Delete Photo</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection