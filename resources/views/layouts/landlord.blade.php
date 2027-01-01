
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Landlord Dashboard | Rentio')</title>
     <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --bg: #F7F5F0;
            --white: #FFFFFF;
            --dark: #202820;
            --green: #315C45;
            --muted: #777D75;
            --border: #E6E3DB;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--dark);
            font-family: 'DM Sans', sans-serif;
        }

        h1, h2, h3, h4 {
            font-family: 'Manrope', sans-serif;
        }

        .landlord-shell {
            min-height: 100vh;
            display: flex;
        }

        .landlord-sidebar {
            width: 255px;
            flex-shrink: 0;
            background: #202820;
            color: white;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 26px 25px;
            font-family: 'Manrope', sans-serif;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -1.5px;
            border-bottom: 1px solid #394239;
        }

        .sidebar-brand span {
            color: #91B59A;
        }

        .sidebar-label {
            padding: 27px 25px 10px;
            color: #A8B0A6;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sidebar-links {
            padding: 0 13px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            margin-bottom: 4px;
            color: #D0D5CF;
            font-size: 13px;
            font-weight: 600;
            border-left: 3px solid transparent;
            transition: .2s ease;
        }

        .sidebar-link:hover {
            background: #303B31;
            color: white;
        }

        .sidebar-link.active {
            background: #35463A;
            color: white;
            border-left-color: #91B59A;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 20px 13px;
            border-top: 1px solid #394239;
        }

        .landlord-main-area {
            min-width: 0;
            flex: 1;
        }

        .landlord-topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .landlord-content {
            max-width: 1450px;
            margin: 0 auto;
            padding: 35px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 13px;
            font-weight: 600;
        }

        .user-avatar {
            width: 37px;
            height: 37px;
            background: #E7EEE8;
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            border-radius: 50%;
        }

        .landlord-mobile-brand {
            display: none;
        }

        @media (max-width: 850px) {
            .landlord-shell {
                display: block;
            }

            .landlord-sidebar {
                width: 100%;
            }

            .sidebar-brand {
                padding: 15px 20px;
            }

            .sidebar-label,
            .sidebar-bottom {
                display: none;
            }

            .sidebar-links {
                display: flex;
                overflow-x: auto;
                padding: 8px 12px;
                gap: 5px;
            }

            .sidebar-link {
                flex-shrink: 0;
                margin: 0;
                padding: 10px 12px;
                border-left: 0;
                border-bottom: 2px solid transparent;
            }

            .sidebar-link.active {
                border-bottom-color: #91B59A;
            }

            .landlord-topbar {
                height: 62px;
                padding: 0 18px;
            }

            .landlord-content {
                padding: 23px 17px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="landlord-shell">

    {{-- Sidebar --}}
    <aside class="landlord-sidebar">

        <a href="{{ route('landlord.dashboard') }}" class="sidebar-brand">
            rentio<span>.</span>
        </a>

        <div class="sidebar-label">Workspace</div>

        <nav class="sidebar-links">

            <a href="{{ route('landlord.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('landlord.dashboard') ? 'active' : '' }}">
                <span>▦</span>
                Dashboard
            </a>

            <a href="{{ route('landlord.properties.index') }}"
               class="sidebar-link {{ request()->routeIs('landlord.properties.*') ? 'active' : '' }}">
                <span>⌂</span>
                My Properties
            </a>

            <a href="{{ route('landlord.properties.create') }}"
               class="sidebar-link {{ request()->routeIs('landlord.properties.create') ? 'active' : '' }}">
                <span>＋</span>
                Add Property
            </a>

            <a href="{{ route('landlord.bookings.index') }}"
               class="sidebar-link {{ request()->routeIs('landlord.bookings.*') ? 'active' : '' }}">
                <span>▤</span>
                Booking Requests
            </a>

            <a href="{{ route('landlord.inquiries.index') }}"
               class="sidebar-link {{ request()->routeIs('landlord.inquiries.*') ? 'active' : '' }}">
                <span>✉</span>
                Inquiries
            </a>

        </nav>

        <div class="sidebar-bottom">
            <a href="{{ route('properties.index') }}" class="sidebar-link">
                <span>↗</span>
                View Marketplace
            </a>

            @if(Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-link w-full text-left">
                        <span>⇥</span>
                        Log out
                    </button>
                </form>
            @endif
        </div>

    </aside>


    {{-- Main area --}}
    <div class="landlord-main-area">

        <header class="landlord-topbar">

            <div>
                <p class="text-xs text-gray-500">LANDLORD WORKSPACE</p>
                <p class="font-semibold text-sm mt-1">
                    @yield('page_heading', 'Dashboard')
                </p>
            </div>

            <x-notification-link />

            <div class="topbar-user">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="hidden sm:block">
                    <p>{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 font-normal">Property owner</p>
                </div>
            </div>

        </header>


        <main class="landlord-content">

            @if(session('success'))
                <div class="mb-6 border border-green-200 bg-green-50 text-green-800 px-5 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 border border-red-200 bg-red-50 text-red-800 px-5 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 border border-red-200 bg-red-50 text-red-800 px-5 py-3 text-sm">
                    <p class="font-semibold mb-2">Please check the following:</p>
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>

@stack('scripts')

</body>
</html>
