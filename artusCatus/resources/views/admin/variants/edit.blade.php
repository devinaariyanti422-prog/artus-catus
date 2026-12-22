@extends('layouts.mainlayout')
@section('title', 'Edit Variant — ' . $variant->name . ' | Artus Catus')
@section('content')

<div class="page-container narrow-container">
    <div class="breadcrumb">
        <a href="{{ route('admin.products.variants.index', $product) }}">&larr; Back to {{ $product->name }} Variants</a>
    </div>

    <section class="form-card">
        <h1>Edit Variant</h1>
        <p class="form-subtitle">Product: <strong>{{ $product->name }}</strong></p>

        <form action="{{ route('admin.products.variants.update', [$product, $variant]) }}" method="POST" class="styled-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="sku">SKU</label>
                <input type="text" id="sku" name="sku" value="{{ old('sku', $variant->sku) }}" required>
                @error('sku') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="name">Variant Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $variant->name) }}" required>
                @error('name') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="price">Variant Price (Rp)</label>
                <input type="number" id="price" name="price" value="{{ old('price', (int) $variant->price) }}" min="0" step="500" required>
                @error('price') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label>Flexible Option Values</label>
                <div id="option-rows" style="display:flex;flex-direction:column;gap:8px;">
                    @forelse ($variant->values as $existingVal)
                        <div class="option-row" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                            <select name="option_ids[]" style="flex:1;min-width:160px;">
                                <option value="">-- Choose Option Type --</option>
                                @foreach ($options as $opt)
                                    <option value="{{ $opt->id }}" {{ $existingVal->variant_option_id == $opt->id ? 'selected' : '' }}>
                                        {{ $opt->name }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="text" name="option_values[]" value="{{ $existingVal->value }}" placeholder="Value" style="flex:1;min-width:180px;">
                            <button type="button" class="btn-table btn-delete remove-row-btn">Remove</button>
                        </div>
                    @empty
                        <div class="option-row" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                            <select name="option_ids[]" style="flex:1;min-width:160px;">
                                <option value="">-- Choose Option Type --</option>
                                @foreach ($options as $opt)
                                    <option value="{{ $opt->id }}">{{ $opt->name }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="option_values[]" placeholder="Value" style="flex:1;min-width:180px;">
                            <button type="button" class="btn-table btn-delete remove-row-btn">Remove</button>
                        </div>
                    @endforelse
                </div>
                <button type="button" id="add-option-row" class="button-outline btn-sm" style="margin-top:8px;">+ Add Another Option</button>
            </div>

            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $variant->is_active) ? 'checked' : '' }} style="width:auto;">
                    <span>Variant active</span>
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="button-primary">Update Variant</button>
                <a href="{{ route('admin.products.variants.index', $product) }}" class="button-outline">Cancel</a>
            </div>
        </form>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('option-rows');
        const addBtn = document.getElementById('add-option-row');

        addBtn.addEventListener('click', function () {
            const firstRow = container.querySelector('.option-row');
            const newRow = firstRow.cloneNode(true);
            newRow.querySelector('select').value = '';
            newRow.querySelector('input').value = '';
            container.appendChild(newRow);
        });

        container.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-row-btn')) {
                const rows = container.querySelectorAll('.option-row');
                if (rows.length > 1) {
                    e.target.closest('.option-row').remove();
                } else {
                    rows[0].querySelector('select').value = '';
                    rows[0].querySelector('input').value = '';
                }
            }
        });
    });
</script>
@endsection