<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Rentio | Find a place to call home')</title>

    <meta name="description" content="@yield('meta_description', 'Discover houses, apartments and rooms for rent across Pakistan with Rentio.')">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --rentio-bg: #F7F5F0;
            --rentio-white: #FFFFFF;
            --rentio-dark: #202820;
            --rentio-green: #315C45;
            --rentio-green-hover: #254936;
            --rentio-muted: #777D75;
            --rentio-border: #E6E3DB;
            --rentio-accent: #B66A4E;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--rentio-bg);
            color: var(--rentio-dark);
            font-family: 'DM Sans', sans-serif;
        }

        h1,
        h2,
        h3,
        h4,
        .brand-font {
            font-family: 'Manrope', sans-serif;
        }

        a {
            text-decoration: none;
        }

        .market-header {
            background: var(--rentio-white);
            border-bottom: 1px solid var(--rentio-border);
        }

        .market-nav {
            max-width: 1280px;
            min-height: 76px;
            margin: auto;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .market-nav>div:last-child {
            flex-wrap: wrap;
        }

        .rentio-logo {
            display: inline-block;
            font-family: 'Manrope', sans-serif;
            font-size: 32px;
            font-weight: 900;
            letter-spacing: -2px;
            line-height: 1;
            background: linear-gradient(110deg,
                    #193D2C 0%,
                    #28734B 35%,
                    #42A66B 70%,
                    #8ACB91 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            transition: transform .25s ease, filter .25s ease;
        }

        .rentio-logo:hover {
            transform: skewX(-5deg);
            filter: brightness(1.12);
        }

        .rentio-logo span {
            color: var(--rentio-green);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            color: #555D55;
            font-size: 14px;
            font-weight: 600;
            transition: color .2s ease;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--rentio-green);
        }

        .nav-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 19px;
            background: var(--rentio-green);
            color: white;
            font-size: 14px;
            font-weight: 600;
            border: 1px solid var(--rentio-green);
            transition: background .2s ease;
        }

        .nav-button:hover {
            background: var(--rentio-green-hover);
        }

        .nav-button-outline {
            background: transparent;
            color: var(--rentio-green);
        }

        .nav-button-outline:hover {
            background: #EDF1ED;
        }

        .market-main {
            min-height: 65vh;
        }

        .market-footer {
            background: var(--rentio-dark);
            color: #E8EAE5;
            margin-top: 80px;
        }

        .footer-inner {
            max-width: 1280px;
            margin: auto;
            padding: 48px 28px 28px;
        }

        .footer-bottom {
            border-top: 1px solid #3A433B;
            margin-top: 35px;
            padding-top: 20px;
            color: #AEB6AC;
            font-size: 13px;
        }

        .rentio-menu-toggle { display: none; }

        @media (max-width: 760px) {
            .market-nav .rentio-menu-toggle { display: inline-flex; }
            .market-nav .nav-links, .market-nav > .rentio-menu-account { display: none; }
            .market-nav[data-menu-open="true"] .nav-links,
            .market-nav[data-menu-open="true"] > .rentio-menu-account { display: flex; width: 100%; }
            .market-nav[data-menu-open="true"] .nav-links { flex-wrap: wrap; }

            .market-nav {
                min-height: 68px;
                padding: 12px 18px;
                flex-wrap: wrap;
            }

            .nav-links {
                width: 100%;
                justify-content: flex-start;
                gap: 20px;
                overflow-x: auto;
                padding-bottom: 5px;
            }

            .nav-links a {
                white-space: nowrap;
            }

            .footer-inner {
                padding: 35px 20px 20px;
            }
        }
    </style>

    <noscript><style>
        @media (max-width: 760px) {
            .market-nav .nav-links, .market-nav > .rentio-menu-account { display: flex; width: 100%; flex-wrap: wrap; }
            .market-nav .rentio-menu-toggle { display: none; }
        }
    </style></noscript>
    @stack('styles')
</head>

<body>

    {{-- Main navigation --}}
    <header class="market-header">
        <nav class="market-nav" x-data="{ mobileOpen: false }" :data-menu-open="mobileOpen" @keydown.escape.window="mobileOpen = false">

            <a href="{{ route('home') }}" class="rentio-logo">
                rentio<span>.</span>
            </a>

            <button type="button" class="rentio-menu-toggle nav-button nav-button-outline" @click="mobileOpen = !mobileOpen"
                :aria-expanded="mobileOpen" aria-controls="rentio-main-links rentio-account-links">Menu</button>

            <div class="nav-links" id="rentio-main-links">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    Home
                </a>

                <a href="{{ route('properties.index') }}"
                    class="{{ request()->routeIs('properties.*') ? 'active' : '' }}">
                    Explore Properties
                </a>

                <a href="{{ route('list-property') }}">
                    List Your Property
                </a>

            </div>

            <div class="rentio-menu-account flex items-center gap-3" id="rentio-account-links">


                @auth
                    <x-notification-link />
                    <details class="relative">
                        <summary class="cursor-pointer text-sm font-semibold text-[#285B43]">My account</summary>
                        <div
                            class="absolute right-0 z-50 min-w-48 space-y-3 border border-[#E5E5DD] bg-white p-4 shadow-sm">
                            <a class="block" href="{{ route('profile.edit') }}">Account settings</a>
                            <a class="block" href="{{ route('bookings.index') }}">My bookings</a>
                            <a class="block" href="{{ route('favorites.index') }}">Saved rentals</a>
                            <a class="block" href="{{ route('inquiries.index') }}">My inquiries</a>
                            @if (auth()->user()->role === 'admin')
                                <a class="block" href="{{ route('admin.dashboard') }}">Admin dashboard</a>
                            @endif
                        </div>
                    </details>
                    @if (auth()->user()->role === 'landlord')
                        <a href="{{ route('landlord.dashboard') }}" class="nav-button nav-button-outline">
                            My Dashboard
                        </a>
                    @endif

                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-button">
                                Logout
                            </button>
                        </form>
                    @endif
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="nav-button nav-button-outline">
                            Log in
                        </a>
                    @endif

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-button">
                            Get Started
                        </a>
                    @endif
                @endauth

            </div>

        </nav>
    </header>


    {{-- Flash messages --}}
    @if (session('success'))
        <div class="max-w-7xl mx-auto px-6 pt-5">
            <div class="border border-green-200 bg-green-50 text-green-800 px-5 py-3 text-sm">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="max-w-7xl mx-auto px-6 pt-5">
            <div class="border border-red-200 bg-red-50 text-red-800 px-5 py-3 text-sm">
                {{ session('error') }}
            </div>
        </div>
    @endif


    {{-- Page content --}}
    <main class="market-main">
        @yield('content')
    </main>


    {{-- Footer --}}
    <footer class="market-footer">
        <div class="footer-inner">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <div>
                    <a href="{{ route('home') }}" class="rentio-logo text-white">
                        rentio<span>.</span>
                    </a>

                    <p class="mt-4 text-sm leading-7 text-gray-300 max-w-sm">
                        Find a place that fits your life.
                        Discover rental properties across Pakistan
                        with a simpler way to connect.
                    </p>
                </div>

                <div>
                    <h3 class="font-bold text-white mb-4">Explore</h3>

                    <div class="flex flex-col gap-3 text-sm text-gray-300">
                        <a href="{{ route('properties.index') }}" class="hover:text-white">
                            All Properties
                        </a>

                        <a href="{{ route('properties.index', ['rental_type' => 'daily']) }}" class="hover:text-white">
                            Daily Rentals
                        </a>

                        <a href="{{ route('properties.index', ['rental_type' => 'monthly']) }}"
                            class="hover:text-white">
                            Monthly Rentals
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold text-white mb-4">Your Account</h3>

                    <div class="flex flex-col gap-3 text-sm text-gray-300">
                        @guest
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="hover:text-white">
                                    Log in
                                </a>
                            @endif

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="hover:text-white">
                                    Create Account
                                </a>
                            @endif
                        @elseif (auth()->user()->role === 'landlord')
                            <a href="{{ route('landlord.dashboard') }}" class="hover:text-white">
                                Dashboard
                            </a>
                        @endguest
                    </div>
                </div>

            </div>

            <div class="footer-bottom flex flex-col sm:flex-row justify-between gap-3">
                <p>© {{ date('Y') }} Rentio. All rights reserved.</p>
                <p>Made for better renting in Pakistan.</p>
            </div>

        </div>
    </footer>

    @stack('scripts')

</body>

</html>
