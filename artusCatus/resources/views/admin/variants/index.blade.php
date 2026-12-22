@extends('layouts.mainlayout')
@section('title', 'Variants — ' . $product->name . ' | Artus Catus')
@section('content')

<div class="page-container">
    <div class="breadcrumb">
        <a href="{{ route('admin.products.index') }}">&larr; Back to Manage Products</a>
    </div>

    <section class="panel-header">
        <div>
            <span class="role-badge role-admin">PRODUCT VARIANTS</span>
            <h1>{{ $product->name }}</h1>
            <p>Base Price: <strong>Rp {{ number_format($product->base_price, 0, ',', '.') }}</strong> &bull; Manage variants, option values, and SKU.</p>
        </div>
        <div class="panel-actions">
            <a href="{{ route('admin.variant-options.index') }}" class="button-outline btn-sm">Manage Option Types</a>
        </div>
    </section>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- TABEL DAFTAR VARIAN MILIK PRODUK INI --}}
    <section class="table-card" style="margin-bottom: 1.5rem;">
        <h2 style="margin-bottom: 0.75rem;">Existing Variants ({{ $product->variants->count() }})</h2>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Variant Name</th>
                        <th>Options</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($product->variants as $variant)
                        <tr>
                            <td><code>{{ $variant->sku }}</code></td>
                            <td><strong>{{ $variant->name }}</strong></td>
                            <td>
                                @forelse ($variant->values as $val)
                                    <span style="display:inline-block;background:#e0f2fe;color:#075985;padding:2px 8px;border-radius:99px;font-size:0.75rem;margin:2px 2px 2px 0;">
                                        {{ $val->option?->name }}: <strong>{{ $val->value }}</strong>
                                    </span>
                                @empty
                                    <span class="text-muted">-</span>
                                @endforelse
                            </td>
                            <td><strong>Rp {{ number_format($variant->price, 0, ',', '.') }}</strong></td>
                            <td>
                                {{ $variant->inventory?->quantity ?? 0 }}
                                <div class="table-subtext">{{ $variant->inventory?->availability ?? 'Habis' }}</div>
                            </td>
                            <td>
                                @if ($variant->is_active)
                                    <span style="background:#dcfce7;color:#166534;padding:2px 8px;border-radius:99px;font-size:0.75rem;font-weight:600;">Active</span>
                                @else
                                    <span style="background:#f1f5f9;color:#475569;padding:2px 8px;border-radius:99px;font-size:0.75rem;font-weight:600;">Inactive</span>
                                @endif
                            </td>
                            <td class="table-actions">
                                <a href="{{ route('admin.products.variants.edit', [$product, $variant]) }}" class="btn-table btn-edit">Edit</a>
                                <form action="{{ route('admin.products.variants.destroy', [$product, $variant]) }}" method="POST"
                                      onsubmit="return confirm('Archive (soft delete) variant {{ $variant->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-table btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">No variants yet for this product. Add one below!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- FORM TAMBAH VARIAN BARU (DENGAN BARIS OPSI DINAMIS) --}}
    <section class="form-card">
        <h2 style="margin-bottom: 0.25rem;">+ Add New Variant</h2>
        <p class="form-subtitle">Creating a variant automatically creates its inventory stock record.</p>

        <form action="{{ route('admin.products.variants.store', $product) }}" method="POST" class="styled-form">
            @csrf

            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:1rem;">
                <div class="form-group">
                    <label for="sku">SKU (Unique Code)</label>
                    <input type="text" id="sku" name="sku" value="{{ old('sku') }}" placeholder="e.g. AC-011-GLD" required>
                    @error('sku') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="name">Variant Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Kait Gold 16cm" required>
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="price">Variant Price (Rp)</label>
                    <input type="number" id="price" name="price" value="{{ old('price', (int) $product->base_price) }}" min="0" step="500" required>
                    @error('price') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="initial_stock">Initial Stock</label>
                    <input type="number" id="initial_stock" name="initial_stock" value="{{ old('initial_stock', 10) }}" min="0" required>
                    @error('initial_stock') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Baris Pasangan Jenis Varian & Nilainya --}}
            <div class="form-group">
                <label>Flexible Option Values (Optional)</label>
                <div id="option-rows" style="display:flex;flex-direction:column;gap:8px;">
                    <div class="option-row" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                        <select name="option_ids[]" style="flex:1;min-width:160px;">
                            <option value="">-- Choose Option Type --</option>
                            @foreach ($options as $opt)
                                <option value="{{ $opt->id }}">{{ $opt->name }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="option_values[]" placeholder="Value (e.g. 16cm, Gold, Putih)" style="flex:1;min-width:180px;">
                        <button type="button" class="btn-table btn-delete remove-row-btn">Remove</button>
                    </div>
                </div>
                <button type="button" id="add-option-row" class="button-outline btn-sm" style="margin-top:8px;">+ Add Another Option</button>
            </div>

            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1" checked style="width:auto;">
                    <span>Variant active (available to select)</span>
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="button-primary">Save Variant</button>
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
                    // Jika tinggal 1 baris, cukup kosongkan isinya
                    rows[0].querySelector('select').value = '';
                    rows[0].querySelector('input').value = '';
                }
            }
        });
    });
</script>
@endsection