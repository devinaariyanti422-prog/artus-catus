@extends('layouts.mainlayout') 
{{--pake mainlayout utk template utama web, jd navbar dan footer gk perlu buat ulang--}}
@section('title', 'Home | Artus Catus') 
{{--ngisi bagian trtntu pd layout, disini utk mntukan title hlmn yg ditampilkan--}}
@section('content') 
{{--mnntkan bagian content yg akn dimskn ke mainlayout--}}

<div class="home-container">

    <section class="hero">
        <div class="hero-content">
            <h1>Artus Catus</h1>
            <p>
                Discover thoughtful handmade creations designed to add a
                personal touch to your everyday life. From charming accessories
                to meaningful bracelet rosaries, every piece is made with care
                and creativity.
            </p>

            {{--link utk arahin user ke page catalog--}}
            <a href="/catalog" class="button-primary">Explore Our Catalog</a>
        </div>
        <img src="{{ asset('images/products/home.jpg') }}" alt="Handmade creations" class="hero-image">
    </section>

    <section class="section catalog-section">
        <div class="section-intro">
            <h2>Top Products</h2>
            <p>
                Explore some of our handmade favorites, thoughtfully created
                to bring joy to your everyday moments.
            </p>
        </div>

        <div class="product-grid">
        {{--looping utk nampilin data produk--}}
            @forelse ($products as $product)
                <article class="product-card">
                    <a href="/catalog/{{ $product->id }}" class="product-card-link">
                        <div class="product-image">
                        {{--ambil gambar dan nama produk dr database--}}
                            @if ($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                >
                            @endif
                        </div>

                        {{--ambil nama dan deskripsi produk dr database--}}
                        <h3>{{ $product->name }}</h3>
                        <p>{{ $product->description }}</p>
                    </a>
                </article>
            
            {{--jika g ada produk yg ditampilin--}}
            @empty
                <p>No products available yet.</p>
            @endforelse
        </div>
    </section>

    {{--nampilin info keunggulan artuscatus--}}
    <section class="section about-section">
        <div class="section-intro">
            <h2>Why Artus Catus?</h2>
            <p>
                At Artus Catus, we believe handmade creations can make everyday
                moments more special. Each piece is thoughtfully crafted to
                bring joy, express your personality, and add meaning to the
                little things in life.
            </p>
        </div>

        <div class="stats-grid">
            <div class="stat-item">
                <h3>10+</h3>
                <p>Unique Designs</p>
            </div>

            <div class="stat-item">
                <h3>100+</h3>
                <p>Happy Customers</p>
            </div>

            <div class="stat-item">
                <h3>500+</h3>
                <p>Products Sold</p>
            </div>

            <div class="stat-item">
                <h3>95%</h3>
                <p>Customer Satisfaction</p>
            </div>
        </div>
    </section>

    {{--nampilin testimoni customer dr database--}}
    <section class="section testimonials-section">
        <div class="section-intro">
            <h2>Testimonials</h2>
            <p>
                Read what our customers have to say about their
                Artus Catus handmade creations.
            </p>
        </div>

        <div class="testimonials-grid">
        {{--looping utk nampilin data testimoni--}}
            @forelse ($testimonials as $testimonial)
                <article class="testimonial-card">

                    <div class="testimonial-content">
                        <div class="testimonial-rating">
                        {{--looping utk nampilin bintang sesuai rating yg dikasih customer--}}
                            @for ($i = 1; $i <= $testimonial->rating; $i++)
                                <span>⭐</span>
                            @endfor
                        </div>

                        {{--ambil testimoni dr database--}}
                        <p>
                            "{{ $testimonial->message }}"
                        </p>

                        <h3>{{ $testimonial->name }}</h3>
                        <span>Customer</span>
                    </div>

                </article>
            @empty
                <p>No testimonials available yet.</p>
            @endforelse
        </div>
    </section>

</div>
@endsection