
@extends('layouts.market')

@section('title', 'Rentio | Find a Place That Feels Like Home')

@section('content')

{{-- HERO SECTION --}}
<section class="relative overflow-hidden bg-[#F4F2EA]">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-6 py-16 lg:grid-cols-2 lg:py-24">

        <div class="max-w-xl">
            <p class="mb-5 flex items-center gap-2 text-xs font-bold uppercase tracking-[0.2em] text-[#39765A]">
                <span class="h-px w-8 bg-[#39765A]"></span>
                A better way to rent in Pakistan
            </p>

            <h1 class="text-5xl font-semibold leading-[1.12] tracking-tight text-[#202923] sm:text-6xl lg:text-7xl">
                Find a place
                <span class="font-serif italic font-normal text-[#39765A]">to call home.</span>
            </h1>

            <p class="mt-6 max-w-md text-base leading-7 text-[#68716B]">
                From a room for a few days to a home for the long term,
                discover rental spaces that fit your life and your budget.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-4">
                <a href="{{ route('properties.index') }}"
                   class="inline-flex items-center gap-3 bg-[#285B43] px-7 py-4 text-sm font-semibold text-white transition hover:bg-[#1D4633]">
                    Explore properties
                    <span aria-hidden="true">→</span>
                </a>

                <a href="#how-it-works"
                   class="text-sm font-semibold text-[#303B33] underline decoration-[#A7B4A9] underline-offset-4 hover:text-[#39765A]">
                    How Rentio works
                </a>
            </div>

            <div class="mt-12 flex items-center gap-8 border-t border-[#DCDDD4] pt-6">
                <div>
                    <p class="text-2xl font-semibold text-[#202923]">3</p>
                    <p class="mt-1 text-xs text-[#777F78]">Flexible rental plans</p>
                </div>
                <div class="h-9 w-px bg-[#DCDDD4]"></div>
                <div>
                    <p class="text-2xl font-semibold text-[#202923]">All</p>
                    <p class="mt-1 text-xs text-[#777F78]">Types of spaces</p>
                </div>
                <div class="h-9 w-px bg-[#DCDDD4]"></div>
                <div>
                    <p class="text-2xl font-semibold text-[#202923]">PK</p>
                    <p class="mt-1 text-xs text-[#777F78]">Pakistan focused</p>
                </div>
            </div>
        </div>

        {{-- HERO IMAGE --}}
        <div class="relative">
            <div class="absolute -right-5 -top-5 h-32 w-32 border border-[#A9B9A8]"></div>

            <div class="relative h-[420px] overflow-hidden bg-[#D9DED3] sm:h-[510px]">
                <img
                    src="{{ asset('images/rentio-hero.jpg') }}"
                    alt="A welcoming modern rental home"
                    class="h-full w-full object-cover"
                >

                <div class="absolute bottom-5 left-5 max-w-xs bg-[#F9F8F2] p-5 shadow-lg">
                    <p class="text-xs uppercase tracking-widest text-[#718074]">
                        Your next chapter
                    </p>
                    <p class="mt-2 font-serif text-2xl text-[#25372B]">
                        Starts with the right space.
                    </p>
                </div>
            </div>

            <div class="absolute -bottom-5 -left-5 hidden h-24 w-24 bg-[#285B43] sm:block"></div>
        </div>
    </div>
</section>


{{-- SEARCH SECTION --}}
<section class="relative z-10 mx-auto -mt-2 max-w-7xl px-6">
    <div class="border border-[#E5E5DD] bg-white p-5 shadow-sm sm:p-7">
        <div class="mb-5">
            <h2 class="text-lg font-semibold text-[#26352B]">
                Find your next rental
            </h2>
            <p class="mt-1 text-sm text-[#858C85]">
                Search by location, property type and rental duration.
            </p>
        </div>

        <x-search-bar :types="$types" :cities="$cities" />
    </div>
</section>


{{-- FEATURED PROPERTIES --}}
<section class="mx-auto max-w-7xl px-6 py-20">

    <div class="mb-9 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-[#39765A]">
                Handpicked for you
            </p>
            <h2 class="font-serif text-4xl text-[#25352A] sm:text-5xl">
                Places worth discovering.
            </h2>
            <p class="mt-3 max-w-lg text-sm leading-6 text-[#7A817A]">
                Explore available spaces and find one that suits your plans.
            </p>
        </div>

        <a href="{{ route('properties.index') }}"
           class="border-b border-[#39765A] pb-1 text-sm font-semibold text-[#285B43] hover:text-[#1D4633]">
            View all properties →
        </a>
    </div>

    @if($featuredProperties->isNotEmpty())
        <div class="grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($featuredProperties as $property)
                <x-property-card :property="$property" />
            @endforeach
        </div>
    @else
        <div class="border border-dashed border-[#D7DCD4] px-6 py-16 text-center">
            <h3 class="font-serif text-2xl text-[#344638]">
                New spaces are on their way.
            </h3>
            <p class="mt-2 text-sm text-[#7C857D]">
                Check back soon to discover available rental properties.
            </p>
        </div>
    @endif

</section>


{{-- POPULAR CITIES --}}
<section class="bg-[#F4F2EA] py-20">
    <div class="mx-auto max-w-7xl px-6">

        <div class="mb-10">
            <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-[#39765A]">
                Explore Pakistan
            </p>
            <h2 class="font-serif text-4xl text-[#25352A] sm:text-5xl">
                Find your city.
            </h2>
            <p class="mt-3 text-sm text-[#7A817A]">
                Start your search in a location that feels right.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($popularCities as $city)
                <a href="{{ route('properties.index', ['city' => $city->city]) }}"
                   class="group flex min-h-36 items-end justify-between border border-[#D9DDD4] bg-[#E9E9DF] p-6 transition hover:border-[#39765A] hover:bg-[#E0E6DC]">
                    <div>
                        <p class="text-xl font-semibold text-[#29392E]">
                            {{ $city->city }}
                        </p>
                        <p class="mt-2 text-xs text-[#7B857B]">
                            Explore rentals
                        </p>
                    </div>
                    <span class="text-xl text-[#39765A] transition group-hover:translate-x-1">→</span>
                </a>
            @empty
                <p class="text-sm text-[#7A817A]">
                    Locations will appear as properties are approved.
                </p>
            @endforelse
        </div>

    </div>
</section>


{{-- HOW IT WORKS --}}
<section id="how-it-works" class="mx-auto max-w-7xl px-6 py-20">

    <div class="max-w-xl">
        <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-[#39765A]">
            Simple from start to finish
        </p>
        <h2 class="font-serif text-4xl text-[#25352A] sm:text-5xl">
            Renting, without the complications.
        </h2>
    </div>

    <div class="mt-12 grid gap-10 border-t border-[#E2E4DD] pt-8 md:grid-cols-3">

        <div>
            <p class="font-serif text-4xl text-[#A6B49F]">01</p>
            <h3 class="mt-5 text-lg font-semibold text-[#29392E]">Discover</h3>
            <p class="mt-3 text-sm leading-7 text-[#778078]">
                Browse available homes, rooms and other spaces.
                Narrow your search using location, budget and rental duration.
            </p>
        </div>

        <div>
            <p class="font-serif text-4xl text-[#A6B49F]">02</p>
            <h3 class="mt-5 text-lg font-semibold text-[#29392E]">Connect</h3>
            <p class="mt-3 text-sm leading-7 text-[#778078]">
                Sign in, send an inquiry or submit a booking request
                to the property owner.
            </p>
        </div>

        <div>
            <p class="font-serif text-4xl text-[#A6B49F]">03</p>
            <h3 class="mt-5 text-lg font-semibold text-[#29392E]">Settle in</h3>
            <p class="mt-3 text-sm leading-7 text-[#778078]">
                Once your booking is approved, coordinate the details
                and get ready for your new space.
            </p>
        </div>

    </div>
</section>


{{-- LANDLORD CTA --}}
<section class="bg-[#244D38]">
    <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 px-6 py-16 md:flex-row md:items-center">

        <div class="max-w-2xl">
            <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-[#B9D1BC]">
                For property owners
            </p>
            <h2 class="font-serif text-4xl leading-tight text-white sm:text-5xl">
                Have a space to rent?
                <span class="italic text-[#C5D8C4]">Put it to work.</span>
            </h2>
            <p class="mt-4 max-w-lg text-sm leading-7 text-[#D0DDD1]">
                List your property on Rentio, manage booking requests
                and connect with people looking for a place.
            </p>
        </div>

        <a href="{{ route('list-property') }}"
           class="shrink-0 bg-[#F4F2EA] px-7 py-4 text-sm font-semibold text-[#244D38] transition hover:bg-white">
            List Your Property →
        </a>

    </div>
</section>

@endsection
