<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Artus Catus')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <header class="site-header">
        <nav class="navbar">
            <a href="/" class="navbar-logo">
                <img src="{{ asset('images/products/logo artuscatus.png') }}" alt="Artus Catus Logo" class="logo-image">
                <span class="logo-text">ARTUS CATUS</span>
            </a>

            <div class="navbar-menu">
                <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
                <a href="/catalog" class="{{ request()->is('catalog*') || request()->is('categories*') ? 'active' : '' }}">Catalog</a>
                <a href="/about" class="{{ request()->is('about') ? 'active' : '' }}">About Us</a>
                <a href="/contact" class="{{ request()->is('contact') ? 'active' : '' }}">Contact</a>

                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="/admin" class="{{ request()->is('admin*') || request()->is('products*') ? 'active' : '' }}">Dashboard</a>
                    @endif
                    <form action="/logout" method="POST" class="navbar-logout-form">
                        @csrf
                        <button type="submit" class="navbar-logout-btn">Logout</button>
                    </form>
                @endauth

                @guest
                    <a href="/login" class="{{ request()->is('login') ? 'active' : '' }}">Login</a>
                    <a href="/register" class="{{ request()->is('register') ? 'active' : '' }}">Register</a>
                @endguest
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <p>
            &copy; {{ date('Y') }} Artus Catus. All rights reserved.
        </p>
    </footer>
</body>
</html>
