
@extends('layouts.market')

@section('title', 'Find Rental Properties in Pakistan | Rentio')

@section('meta_description', 'Browse houses, apartments, rooms and other rental properties across Pakistan on Rentio.')

@section('content')

{{-- Page Introduction --}}
<section class="bg-[#f1f0e9] border-b border-[#e5e3d9]">

    <div class="max-w-7xl mx-auto px-5 lg:px-8 py-14 lg:py-20">

        <div class="max-w-3xl">

            <p class="text-xs font-bold tracking-[0.2em] uppercase text-[#9b704e] mb-5">
                FIND YOUR NEXT PLACE
            </p>

            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight tracking-tight text-[#24352c]">
                A place to call
                <span class="text-[#1c6b50]">your own.</span>
            </h1>

            <p class="text-[#71776d] text-base md:text-lg leading-7 mt-6 max-w-2xl">
                From a room for a few days to a home for the long term,
                discover rental spaces that fit your plans and your budget.
            </p>

        </div>

        <div class="mt-10">
            <x-search-bar :types="$types" :cities="$cities" />
        </div>

    </div>

</section>


{{-- Property Results --}}
<section class="max-w-7xl mx-auto px-5 lg:px-8 py-14">

    {{-- Heading and Results Count --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">

        <div>
            <p class="text-xs uppercase tracking-[0.16em] font-bold text-[#9b704e]">
                EXPLORE RENTALS
            </p>

            <h2 class="text-2xl md:text-3xl font-bold text-[#26372e] mt-2">
                Available properties
            </h2>

            <p class="text-sm text-[#858980] mt-2">
                Find a space that works for you.
            </p>
        </div>

        <p class="text-sm text-[#777c72]">
            <span class="font-bold text-[#26372e]">
                {{ $properties->total() }}
            </span>
            {{ Str::plural('property', $properties->total()) }} found
        </p>

    </div>


    {{-- Active Filters --}}
    @if(request()->hasAny(['search', 'city', 'property_type', 'rental_type', 'min_price', 'max_price']))

        <div class="flex flex-wrap items-center gap-2 mb-7">

            <span class="text-xs font-bold text-[#777c72] mr-1">
                FILTERS:
            </span>

            @foreach([
                'search' => 'Search',
                'city' => 'City',
                'property_type' => 'Type',
                'rental_type' => 'Period',
                'min_price' => 'Minimum price',
                'max_price' => 'Maximum price',
            ] as $key => $label)

                @if(request()->filled($key))
                    <span class="bg-[#e9eee8] text-[#345640] px-3 py-1.5 text-xs font-semibold">
                        {{ $label }}:
                        {{ $key === 'property_type' ? ucfirst(request($key)) : request($key) }}
                    </span>
                @endif

            @endforeach

            <a href="{{ route('properties.index') }}"
               class="text-xs font-bold text-[#9b6045] hover:underline ml-2">
                Clear all
            </a>

        </div>

    @endif


    {{-- Property Grid --}}
    @if($properties->count())

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-9">

            @foreach($properties as $property)

                <x-property-card :property="$property" />

            @endforeach

        </div>

        {{-- Pagination --}}
        <div class="mt-12">
            {{ $properties->links() }}
        </div>

    @else

        {{-- Empty State --}}
        <div class="border border-[#e5e3d9] bg-white px-6 py-16 text-center">

            <div class="w-14 h-14 mx-auto flex items-center justify-center bg-[#edf1eb] text-[#42664d] text-2xl">
                ⌕
            </div>

            <h3 class="text-xl font-bold text-[#29382e] mt-5">
                No properties found
            </h3>

            <p class="text-sm text-[#858980] mt-2 max-w-md mx-auto leading-6">
                We couldn't find properties matching your search.
                Try changing your filters or exploring another location.
            </p>

            <a href="{{ route('properties.index') }}"
               class="inline-block mt-6 bg-[#1c6b50] text-white px-6 py-3 text-sm font-bold hover:bg-[#154d3b] transition">
                View All Properties
            </a>

        </div>

    @endif

</section>


{{-- Landlord Call to Action --}}
<section class="max-w-7xl mx-auto px-5 lg:px-8 pb-16">

    <div class="bg-[#203a30] px-7 py-10 md:px-12 md:py-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-8">

        <div class="max-w-xl">

            <p class="text-xs tracking-[0.18em] font-bold text-[#c79a72] uppercase">
                HAVE A PROPERTY?
            </p>

            <h2 class="text-2xl md:text-3xl font-bold text-white mt-3">
                Your property could be someone's next home.
            </h2>

            <p class="text-sm text-[#c7d1c8] mt-3 leading-6">
                Create a listing, share its details and connect with
                people looking for a place to rent.
            </p>

        </div>

        <div class="shrink-0">

            @auth
                <a href="{{ route('list-property') }}"
                   class="inline-block bg-[#d5a477] text-[#25362c] px-6 py-3 text-sm font-bold hover:bg-[#e2b68f] transition">
                    List Your Property →
                </a>
            @else
                <a href="{{ route('list-property') }}"
                   class="inline-block bg-[#d5a477] text-[#25362c] px-6 py-3 text-sm font-bold hover:bg-[#e2b68f] transition">
                    Create an Account →
                </a>
            @endauth

        </div>

    </div>

</section>

@endsection
