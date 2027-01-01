
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel | Rentio')</title>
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

        .admin-shell {
            min-height: 100vh;
            display: flex;
        }

        .admin-sidebar {
            width: 255px;
            flex-shrink: 0;
            background: #202820;
            color: white;
            display: flex;
            flex-direction: column;
        }

        .admin-brand {
            padding: 26px 25px;
            border-bottom: 1px solid #394239;
            font-family: 'Manrope', sans-serif;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -1.5px;
            color: white;
        }

        .admin-brand span {
            color: #91B59A;
        }

        .admin-tag {
            margin: 20px 25px 0;
            display: inline-block;
            width: fit-content;
            padding: 5px 9px;
            background: #39463A;
            color: #C7D8C9;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .admin-section-label {
            padding: 25px 25px 10px;
            color: #A8B0A6;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .admin-links {
            padding: 0 13px;
        }

        .admin-link {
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

        .admin-link:hover {
            background: #303B31;
            color: white;
        }

        .admin-link.active {
            background: #35463A;
            color: white;
            border-left-color: #91B59A;
        }

        .admin-sidebar-bottom {
            margin-top: auto;
            padding: 20px 13px;
            border-top: 1px solid #394239;
        }

        .admin-main-area {
            flex: 1;
            min-width: 0;
        }

        .admin-topbar {
            height: 76px;
            padding: 0 35px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .admin-content {
            max-width: 1450px;
            margin: 0 auto;
            padding: 35px;
        }

        .admin-avatar {
            width: 37px;
            height: 37px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #E7EEE8;
            color: var(--green);
            border-radius: 50%;
            font-weight: 700;
        }

        @media (max-width: 850px) {
            .admin-shell {
                display: block;
            }

            .admin-sidebar {
                width: 100%;
            }

            .admin-brand {
                padding: 15px 20px;
            }

            .admin-tag,
            .admin-section-label,
            .admin-sidebar-bottom {
                display: none;
            }

            .admin-links {
                display: flex;
                overflow-x: auto;
                padding: 8px 12px;
                gap: 5px;
            }

            .admin-link {
                flex-shrink: 0;
                margin: 0;
                padding: 10px 12px;
                border-left: 0;
                border-bottom: 2px solid transparent;
            }

            .admin-link.active {
                border-bottom-color: #91B59A;
            }

            .admin-topbar {
                height: 62px;
                padding: 0 18px;
            }

            .admin-content {
                padding: 23px 17px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="admin-shell">

    {{-- Admin sidebar --}}
    <aside class="admin-sidebar">

        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            rentio<span>.</span>
        </a>

        <span class="admin-tag">ADMINISTRATION</span>

        <div class="admin-section-label">Management</div>

        <nav class="admin-links">

            <a href="{{ route('admin.dashboard') }}"
               class="admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span>▦</span>
                Dashboard
            </a>

            <a href="{{ route('admin.properties.index') }}"
               class="admin-link {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}">
                <span>⌂</span>
                Properties
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="admin-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <span>♙</span>
                Users
            </a>

            <a href="{{ route('admin.reports.index') }}"
               class="admin-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <span>⚑</span>
                Reports
            </a>

        </nav>

        <div class="admin-sidebar-bottom">

            <a href="{{ route('home') }}" class="admin-link">
                <span>↗</span>
                Visit Website
            </a>

            @if(Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="admin-link w-full text-left">
                        <span>⇥</span>
                        Log out
                    </button>
                </form>
            @endif

        </div>

    </aside>


    {{-- Admin workspace --}}
    <div class="admin-main-area">

        <header class="admin-topbar">

            <div>
                <p class="text-xs text-gray-500">RENTIO ADMINISTRATION</p>
                <p class="font-semibold text-sm mt-1">
                    @yield('page_heading', 'Overview')
                </p>
            </div>

            <div class="flex items-center gap-3">

                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500">Administrator</p>
                </div>

                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>


        <main class="admin-content">
            <div class="mb-5"><x-notification-link /></div>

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
