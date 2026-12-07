<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'user') {
            abort(403);
        }

        $data = $request->validate([
            'catalog_id' => 'required|exists:catalogs,id',
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string|min:5|max:500',
        ]);

        $user = Auth::user();
        $data['user_id'] = Auth::id();
        $data['name'] = $user->name;

        Testimonial::create($data);

        return back()->with('success', 'Thank you! Your review has been submitted.');
    }
}
