@extends('layouts.mainlayout')
@section('title', 'Variant Options | Artus Catus')
@section('content')

<div class="page-container narrow-container">
    <section class="panel-header">
        <div>
            <span class="role-badge role-admin">ADMIN CRUD</span>
            <h1>Variant Options</h1>
            <p>Manage flexible variant types (e.g. Ukuran, Warna, Tipe Kait, Frame).</p>
        </div>
        <div class="panel-actions">
            <a href="{{ route('admin.products.index') }}" class="button-outline btn-sm">Manage Products</a>
            <a href="{{ route('admin.dashboard') }}" class="button-outline btn-sm">Back to Admin</a>
        </div>
    </section>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div style="background:#fee2e2;color:#991b1b;padding:0.85rem 1rem;border-radius:10px;margin-bottom:1rem;">
            {{ session('error') }}
        </div>
    @endif

    {{-- Form Tambah Jenis Varian Baru --}}
    <section class="form-card" style="margin-bottom: 1.5rem;">
        <h2 style="margin-bottom: 0.75rem;">Add New Variant Option</h2>
        <form action="{{ route('admin.variant-options.store') }}" method="POST" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-start;">
            @csrf
            <div style="flex:1;min-width:220px;">
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Panjang Tali, Bahan Manik..." required
                       style="width:100%;padding:0.65rem 0.9rem;border:1px solid #cbd5e1;border-radius:8px;">
                @error('name') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="button-primary btn-sm">+ Add Option</button>
        </form>
    </section>

    {{-- Tabel Daftar Jenis Varian + Edit Inline --}}
    <section class="table-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Option Name</th>
                        <th>Used By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($options as $option)
                        <tr>
                            <td>#{{ $option->id }}</td>
                            <td>
                                <form action="{{ route('admin.variant-options.update', $option) }}" method="POST" style="display:flex;gap:8px;align-items:center;">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" value="{{ $option->name }}" required
                                           style="padding:0.4rem 0.65rem;border:1px solid #cbd5e1;border-radius:6px;min-width:170px;">
                                    <button type="submit" class="btn-table btn-edit">Save</button>
                                </form>
                            </td>
                            <td>{{ $option->variant_values_count }} variant(s)</td>
                            <td>
                                <form action="{{ route('admin.variant-options.destroy', $option) }}" method="POST"
                                      onsubmit="return confirm('Delete option {{ $option->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-table btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No variant options yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection