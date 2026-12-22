<?php

namespace App\Http\Controllers;

use App\Models\VariantOption;
use Illuminate\Http\Request;

class VariantOptionController extends Controller
{
    public function index()
    {
        $options = VariantOption::withCount('variantValues')
            ->orderBy('name')
            ->get();

        return view('admin.variant-options.index', compact('options'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:60|unique:variant_options,name',
        ]);

        VariantOption::create($data);

        return redirect()->route('admin.variant-options.index')
            ->with('success', 'Variant option added successfully.');
    }

    public function update(Request $request, VariantOption $variantOption)
    {
        $data = $request->validate([
            'name' => 'required|string|max:60|unique:variant_options,name,' . $variantOption->id,
        ]);

        $variantOption->update($data);

        return redirect()->route('admin.variant-options.index')
            ->with('success', 'Variant option updated successfully.');
    }

    public function destroy(VariantOption $variantOption)
    {
        // Cegah hapus jika jenis varian ini masih dipakai di produk
        if ($variantOption->variantValues()->exists()) {
            return redirect()->route('admin.variant-options.index')
                ->with('error', 'Cannot delete "' . $variantOption->name . '" because it is still used by product variants.');
        }

        $variantOption->delete();

        return redirect()->route('admin.variant-options.index')
            ->with('success', 'Variant option deleted successfully.');
    }
}