@extends('layouts.market')

@section('title', 'Find Rental Properties in Pakistan | Rentio')
@section('meta_description', 'Browse houses, apartments, rooms and other rental properties across Pakistan on Rentio.')

@section('content')
{{-- Page Introduction --}}
<section class="bg-[#f1f0e9] border-b border-[#e5e3d9]">
    <div class="max-w-7xl mx-auto px-5 lg:px-8 py-14 lg:py-20">
        <div class="max-w-3xl">
            <p class="text-xs font-bold tracking-[0.2em] uppercase text-[#9b704e] mb-5">FIND YOUR NEXT PLACE</p>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight tracking-tight text-[#24352c]">
                A place to call <span class="text-[#1c6b50]">your own.</span>
            </h1>
            <p class="text-[#71776d] text-base md:text-lg leading-7 mt-6 max-w-2xl">
                From a room for a few days to a home for the long term,
                discover rental spaces that fit your plans and your budget.
            </p>
        </div>
        <div class="mt-10"><x-search-bar :types="$types" :cities="$cities" /></div>
    </div>
</section>

{{-- Property Results --}}
<section class="max-w-7xl mx-auto px-5 lg:px-8 py-14">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-xs uppercase tracking-[0.16em] font-bold text-[#9b704e]">EXPLORE RENTALS</p>
            <h2 class="text-2xl md:text-3xl font-bold text-[#26372e] mt-2">Available properties</h2>
            <p class="text-sm text-[#858980] mt-2">Find a space that works for you.</p>
        </div>
        <p class="text-sm text-[#777c72]">
            <span class="font-bold text-[#26372e]">{{ $properties->total() }}</span>
            {{ Str::plural('property', $properties->total()) }} found
        </p>
    </div>

    @if(request()->hasAny(['search', 'city', 'property_type', 'rental_type', 'min_price', 'max_price', 'bedrooms', 'furnished', 'sort']))
        <div class="flex flex-wrap items-center gap-2 mb-7">
            <span class="text-xs font-bold text-[#777c72] mr-1">FILTERS:</span>
            @foreach([
                'search' => 'Search',
                'city' => 'City',
                'property_type' => 'Type',
                'rental_type' => 'Period',
                'min_price' => 'Minimum price',
                'max_price' => 'Maximum price',
                'bedrooms' => 'Minimum bedrooms',
                'furnished' => 'Furnished',
                'sort' => 'Sort',
            ] as $key => $label)
                @if(request()->filled($key))
                    <span class="bg-[#e9eee8] text-[#345640] px-3 py-1.5 text-xs font-semibold">
                        {{ $label }}: {{ $key === 'furnished' ? (request($key) === '1' ? 'Yes' : 'No') : ucfirst(str_replace('_', ' ', request($key))) }}
                    </span>
                @endif
            @endforeach
            <a href="{{ route('properties.index') }}" class="text-xs font-bold text-[#9b6045] hover:underline ml-2">Clear all</a>
        </div>
    @endif

    {{-- Property Map --}}
    <section class="mb-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-5">
            <div>
                <p class="text-xs uppercase tracking-[0.16em] font-bold text-[#9b704e]">EXPLORE BY LOCATION</p>
                <h2 class="text-2xl font-bold text-[#26372e] mt-2">Find properties on the map</h2>
                <p class="text-sm text-[#858980] mt-2">Explore rental locations across Pakistan.</p>
            </div>
            <span class="text-sm text-[#777c72]">{{ $mapProperties->count() }} locations available</span>
        </div>
        <div class="relative border border-[#e5e3d9] bg-[#f1f0e9]">
            <div id="rentio-map" role="region" aria-label="Rental property locations" class="w-full h-[380px] md:h-[460px] z-0"></div>
            @if($mapProperties->isEmpty())
                <div class="absolute bottom-4 left-4 right-4 md:right-auto bg-white px-4 py-3 shadow-md z-[400] max-w-sm">
                    <p class="text-sm font-semibold text-[#26372e]">No mapped rentals match these filters</p>
                    <p class="text-xs text-[#777c72] mt-1">Try broadening your search. Only listings with saved locations appear on the map.</p>
                </div>
            @endif
        </div>
        <p class="text-xs text-[#858980] mt-3">Map data © OpenStreetMap contributors.</p>
    </section>

    {{-- Property Grid --}}
    @if($properties->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-9">
            @foreach($properties as $property)
                <x-property-card :property="$property" />
            @endforeach
        </div>
        <div class="mt-12">{{ $properties->links() }}</div>
    @else
        <div class="border border-[#e5e3d9] bg-white px-6 py-16 text-center">
            <div class="w-14 h-14 mx-auto flex items-center justify-center bg-[#edf1eb] text-[#42664d] text-2xl">⌕</div>
            <h3 class="text-xl font-bold text-[#29382e] mt-5">No properties found</h3>
            <p class="text-sm text-[#858980] mt-2 max-w-md mx-auto leading-6">
                We couldn't find properties matching your search.
                Try changing your filters or exploring another location.
            </p>
            <a href="{{ route('properties.index') }}" class="inline-block mt-6 bg-[#1c6b50] text-white px-6 py-3 text-sm font-bold hover:bg-[#154d3b] transition">
                View All Properties
            </a>
        </div>
    @endif
</section>

{{-- Landlord Call to Action --}}
<section class="max-w-7xl mx-auto px-5 lg:px-8 pb-16">
    <div class="bg-[#203a30] px-7 py-10 md:px-12 md:py-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-8">
        <div class="max-w-xl">
            <p class="text-xs tracking-[0.18em] font-bold text-[#c79a72] uppercase">HAVE A PROPERTY?</p>
            <h2 class="text-2xl md:text-3xl font-bold text-white mt-3">Your property could be someone's next home.</h2>
            <p class="text-sm text-[#c7d1c8] mt-3 leading-6">Create a listing, share its details and connect with people looking for a place to rent.</p>
        </div>
        <div class="shrink-0">
            @auth
                <a href="{{ route('list-property') }}" class="inline-block bg-[#d5a477] text-[#25362c] px-6 py-3 text-sm font-bold hover:bg-[#e2b68f] transition">List Your Property →</a>
            @else
                <a href="{{ route('list-property') }}" class="inline-block bg-[#d5a477] text-[#25362c] px-6 py-3 text-sm font-bold hover:bg-[#e2b68f] transition">Create an Account →</a>
            @endauth
        </div>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
    #rentio-map { height: 380px; font-family: 'DM Sans', sans-serif; }
    @media (min-width: 768px) { #rentio-map { height: 460px; } }
    .leaflet-popup-content-wrapper { border-radius: 3px; }
    .leaflet-popup-content { margin: 14px 18px; }
    .rentio-popup-title { font-weight: 700; color: #26372e; font-size: 14px; margin-bottom: 5px; }
    .rentio-popup-location { color: #777c72; font-size: 12px; margin-bottom: 8px; }
    .rentio-popup-price { color: #1c6b50; font-weight: 700; font-size: 14px; }
    .rentio-popup-link { display: inline-block; margin-top: 10px; color: #1c6b50; font-size: 12px; font-weight: 700; text-decoration: underline; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    function initializeRentioMap() {
        const mapElement = document.getElementById('rentio-map');
        if (!mapElement || mapElement.dataset.initialized === 'true' || typeof L === 'undefined') {
            return;
        }

        mapElement.dataset.initialized = 'true';
        const properties = @js($mapProperties);
        const map = L.map(mapElement).setView([30.3753, 69.3451], 5);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        }).addTo(map);

        const markers = [];
        properties.forEach(function (property) {
            if (property.latitude === null || property.longitude === null ||
                property.latitude === '' || property.longitude === '') {
                return;
            }
            const latitude = Number(property.latitude);
            const longitude = Number(property.longitude);
            if (!Number.isFinite(latitude) || !Number.isFinite(longitude) ||
                latitude < -90 || latitude > 90 || longitude < -180 || longitude > 180) {
                return;
            }

            const marker = L.marker([latitude, longitude]).addTo(map);
            const popup = document.createElement('div');
            const title = document.createElement('div');
            title.className = 'rentio-popup-title';
            title.textContent = property.title;
            const location = document.createElement('div');
            location.className = 'rentio-popup-location';
            location.textContent = property.area + ', ' + property.city;
            const price = document.createElement('div');
            price.className = 'rentio-popup-price';
            const rentalPeriod = { daily: '/ day', weekly: '/ week', monthly: '/ month' };
            price.textContent = 'Rs. ' + Number(property.price).toLocaleString('en-PK') +
                (rentalPeriod[property.rental_type] || '');
            const link = document.createElement('a');
            link.className = 'rentio-popup-link';
            link.href = property.url;
            link.textContent = 'View property →';
            popup.append(title, location, price, link);
            marker.bindPopup(popup);
            markers.push(marker);
        });

        if (markers.length > 0) {
            map.fitBounds(L.featureGroup(markers).getBounds().pad(0.15), { maxZoom: 13 });
        }

        requestAnimationFrame(function () { map.invalidateSize(); });
        if (typeof ResizeObserver !== 'undefined') {
            new ResizeObserver(function () { map.invalidateSize(); }).observe(mapElement);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeRentioMap, { once: true });
    } else {
        initializeRentioMap();
    }
</script>
@endpush