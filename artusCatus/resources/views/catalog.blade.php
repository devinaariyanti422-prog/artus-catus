@extends('layouts.mainlayout')
@section('title', $title)
@section('content')

<div class="catalog-page">
    <section class="catalog-header">
        <h1>{{$pagetitle}}</h1>
        <p>{{$subtitle}}</p>
    </section>

    <section class="products-section">
        <div class="products-grid">
        {{--looping data products dan menampilkan setiap produk--}}
            @forelse ($products as $product)
                <div class="product-card">
                {{--nampilin gmbr produk dari gambat yg disimpan di database--}}
                    <img src="{{ asset($product->image) }}"
                         alt="{{ $product->name }}">
                    <div class="product-info">
                    {{--nampilin nama, deskripsi, dan harga produk--}}
                        <h3>{{ $product->name }}</h3>
                        <p>{{ $product->description }}</p>
                        <h3 class="product-price">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </h3>
                    </div>
                </div>

            {{--jika tidak ada produk, tampilkan pesan--}}
            @empty
                <p>No products available yet.</p>
            @endforelse
        </div>
    </section>

    {{-- menampilkan testimonial pelanggan yang dikirim oleh Controller. --}}
    <section class="testimonial-section">
        <h2>What Our Customers Say</h2>
        <div class="testimonial-list">
        {{-- melakukan looping untuk setiap data testimonial yang dikirim Controller. --}}
            @foreach ($testimonials as $testimonial)
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                    {{-- melakukan looping untuk menampilkan bintang sesuai dengan rating yang diberikan oleh pelanggan. --}}
                        @for ($i = 0; $i < $testimonial->rating; $i++)
                            <span>⭐</span>
                        @endfor
                    </div>
                    <p>{{ $testimonial->message }}</p>
                    <h3>{{ $testimonial->name }}</h3>
                </div>
            @endforeach
        </div>
    </section>

</div>
@endsection