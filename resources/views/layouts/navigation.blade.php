
<nav class="bg-[#f8f7f2] border-b border-[#e8e5dc]">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="h-20 flex items-center justify-between">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="text-3xl font-extrabold tracking-tight text-[#183c32]">
                    rentio<span class="text-[#b8794b]">.</span>
                </span>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}"
                   class="text-sm font-medium {{ request()->routeIs('home') ? 'text-[#1c6b50]' : 'text-[#55574f] hover:text-[#1c6b50]' }}">
                    Home
                </a>

                <a href="{{ route('properties.index') }}"
                   class="text-sm font-medium {{ request()->routeIs('properties.*') ? 'text-[#1c6b50]' : 'text-[#55574f] hover:text-[#1c6b50]' }}">
                    Find Properties
                </a>

                @auth
                    <a href="{{ route('bookings.index') }}"
                       class="text-sm font-medium text-[#55574f] hover:text-[#1c6b50]">
                        My Bookings
                    </a>

                    <a href="{{ route('favorites.index') }}"
                       class="text-sm font-medium text-[#55574f] hover:text-[#1c6b50]">
                        Saved
                    </a>
                @endauth
            </div>

            {{-- Account Actions --}}
            <div class="flex items-center gap-3">
                @guest
                    <a href="{{ route('login') }}"
                       class="text-sm font-semibold text-[#263b32] hover:text-[#1c6b50]">
                        Log in
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-[#1c6b50] text-white px-5 py-2.5 text-sm font-semibold rounded-md hover:bg-[#154d3b] transition">
                        Get Started
                    </a>
                @else
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="hidden sm:inline text-sm font-semibold text-[#1c6b50]">
                            Admin Panel
                        </a>
                    @elseif (auth()->user()->role === 'landlord')
                        <a href="{{ route('landlord.dashboard') }}"
                           class="hidden sm:inline text-sm font-semibold text-[#1c6b50]">
                            My Dashboard
                        </a>
                    @endif

                    <div class="flex items-center gap-3 border-l border-[#dedbd1] pl-4">
                        <span class="hidden sm:block text-sm font-medium text-[#343b34]">
                            {{ auth()->user()->name }}
                        </span>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="text-sm text-[#8a4e3c] hover:underline">
                                Logout
                            </button>
                        </form>
                    </div>
                @endguest
            </div>

        </div>
    </div>
</nav>
