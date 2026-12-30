
@extends('layouts.market')

@section('title', $property->title . ' | Rentio')

@section('meta_description', Str::limit($property->description, 155))

@section('content')

@php
    $primaryImage = $property->images->firstWhere('is_primary', true)
        ?? $property->images->first();

    $otherImages = $property->images
        ->reject(fn ($image) => $primaryImage && $image->id === $primaryImage->id)
        ->take(4);

    $periodLabels = [
        'daily' => 'day',
        'weekly' => 'week',
        'monthly' => 'month',
    ];

    $period = $periodLabels[$property->rental_type]
        ?? $property->rental_type;

    $galleryImages = collect();

    if ($primaryImage) {
        $galleryImages->push($primaryImage);
    }

    $galleryImages = $galleryImages->concat($otherImages);
@endphp

<div class="max-w-7xl mx-auto px-5 lg:px-8 py-9">

    {{-- Breadcrumb --}}
    <div class="text-sm text-[#858980] mb-7">
        <a href="{{ route('home') }}" class="hover:text-[#1c6b50]">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ route('properties.index') }}" class="hover:text-[#1c6b50]">Properties</a>
        <span class="mx-2">/</span>
        <span class="text-[#29382e]">{{ $property->title }}</span>
    </div>

    {{-- Heading --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-7">

        <div>
            <p class="text-xs font-bold tracking-[0.16em] text-[#a27651] uppercase">
                {{ ucfirst($property->property_type) }}
                @if($property->is_verified)
                    · VERIFIED LISTING
                @endif
            </p>

            <h1 class="text-3xl md:text-4xl font-extrabold text-[#25372d] mt-2">
                {{ $property->title }}
            </h1>

            <p class="text-[#777d72] mt-3 text-sm">
                <x-rentio-icon name="location" class="inline mr-1 text-[#1c6b50]" />
                {{ $property->address ? $property->address . ', ' : '' }}
                {{ $property->area ? $property->area . ', ' : '' }}
                {{ $property->city }}, Pakistan
            </p>
        </div>

        {{-- Save Property --}}
        <div>
            @auth
                <form action="{{ route('favorites.toggle', $property->id) }}" method="POST">
                    @csrf

                    <button type="submit"
                        class="border border-[#deded5] px-5 py-3 text-sm font-semibold flex items-center gap-2 hover:border-[#1c6b50] transition">
                        <x-rentio-icon name="heart"
                            class="{{ $isSaved ? 'text-red-600' : 'text-[#687267]' }}" />
                        {{ $isSaved ? 'Saved Property' : 'Save Property' }}
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="border border-[#deded5] px-5 py-3 text-sm font-semibold inline-flex items-center gap-2 hover:border-[#1c6b50]">
                    <x-rentio-icon name="heart" />
                    Save Property
                </a>
            @endauth
        </div>

    </div>

    {{-- Photo Gallery --}}
    <section class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-12">

        <div class="bg-[#eeeee7] min-h-[280px] md:min-h-[430px]">
            @if($primaryImage)
                <img src="{{ asset('storage/' . $primaryImage->image_path) }}"
                     alt="{{ $property->title }}"
                     class="w-full h-full min-h-[280px] md:min-h-[430px] object-cover">
            @else
                <div class="h-full min-h-[280px] md:min-h-[430px] flex items-center justify-center text-[#858980]">
                    No property image available
                </div>
            @endif
        </div>

        <div class="grid grid-cols-2 gap-3">

            @forelse($otherImages as $image)
                <img src="{{ asset('storage/' . $image->image_path) }}"
                     alt="{{ $property->title }}"
                     class="w-full h-full min-h-[130px] md:min-h-[210px] object-cover">
            @empty
                <div class="col-span-2 bg-[#eeeee7] flex items-center justify-center text-sm text-[#858980]">
                    More photos coming soon
                </div>
            @endforelse

        </div>

    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

        {{-- Main Details --}}
        <div class="lg:col-span-2 space-y-11">

            {{-- Overview --}}
            <section>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-xs uppercase tracking-widest text-[#a27651] font-bold">
                            PROPERTY OVERVIEW
                        </p>

                        <h2 class="text-2xl font-bold text-[#29382e] mt-2">
                            About this place
                        </h2>
                    </div>

                    <div class="text-sm text-[#777d72]">
                        Listed by
                        <span class="font-semibold text-[#29382e]">
                            {{ $property->user->name ?? 'Property owner' }}
                        </span>
                    </div>
                </div>

                <p class="text-[#62695f] leading-8 mt-5 whitespace-pre-line">
                    {{ $property->description }}
                </p>
            </section>

            <div class="border-t border-[#e6e4db]"></div>

            {{-- Property Facts --}}
            <section>
                <h2 class="text-2xl font-bold text-[#29382e] mb-6">
                    Property details
                </h2>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-y-7">

                    <div>
                        <p class="text-xs text-[#858980]">Bedrooms</p>
                        <p class="font-bold text-[#29382e] mt-1">
                            {{ $property->bedrooms ?? 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#858980]">Bathrooms</p>
                        <p class="font-bold text-[#29382e] mt-1">
                            {{ $property->bathrooms ?? 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#858980]">Property type</p>
                        <p class="font-bold text-[#29382e] mt-1 capitalize">
                            {{ $property->property_type }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#858980]">Area</p>
                        <p class="font-bold text-[#29382e] mt-1">
                            {{ $property->area_size ? $property->area_size . ' ' . $property->area_unit : 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#858980]">Furnishing</p>
                        <p class="font-bold text-[#29382e] mt-1">
                            {{ $property->furnished ? 'Furnished' : 'Unfurnished' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#858980]">Rental period</p>
                        <p class="font-bold text-[#29382e] mt-1 capitalize">
                            {{ $property->rental_type }}
                        </p>
                    </div>

                </div>
            </section>

            <div class="border-t border-[#e6e4db]"></div>

            {{-- Amenities --}}
            <section>
                <h2 class="text-2xl font-bold text-[#29382e] mb-5">
                    What this property offers
                </h2>

                @if($property->amenities->count())
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach($property->amenities as $amenity)
                            <div class="flex items-center gap-3 text-sm text-[#596257]">
                                <span class="text-[#1c6b50]">✓</span>
                                {{ $amenity->name }}
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-[#858980]">
                        No amenities have been added to this listing.
                    </p>
                @endif
            </section>

            <div class="border-t border-[#e6e4db]"></div>

            {{-- Location --}}
            <section>
                <h2 class="text-2xl font-bold text-[#29382e] mb-2">
                    Location
                </h2>

                <p class="text-sm text-[#777d72] mb-5">
                    {{ $property->area ? $property->area . ', ' : '' }}
                    {{ $property->city }}, Pakistan
                </p>

                @if($property->latitude && $property->longitude)
                    <div id="property-map"
                         class="w-full h-80 border border-[#e5e3d9] z-0"
                         data-lat="{{ $property->latitude }}"
                         data-lng="{{ $property->longitude }}">
                    </div>
                @else
                    <div class="bg-[#eeeee7] border border-[#e5e3d9] p-8 text-center">
                        <x-rentio-icon name="location" size="28" class="mx-auto text-[#1c6b50]" />
                        <p class="font-semibold text-[#29382e] mt-3">
                            {{ $property->city }}
                        </p>
                        <p class="text-sm text-[#858980] mt-1">
                            Exact map location has not been provided.
                        </p>
                    </div>
                @endif
            </section>

            {{-- Report Listing --}}
            <section class="border-t border-[#e6e4db] pt-7">
                @auth
                    <details class="text-sm">
                        <summary class="cursor-pointer font-semibold text-[#8a5944]">
                            Report this listing
                        </summary>

                        <form action="{{ route('reports.store', $property->id) }}"
                              method="POST"
                              class="mt-5 space-y-4 max-w-lg">
                            @csrf

                            <select name="reason" required
                                    class="w-full border border-[#deded5] px-4 py-3 bg-white">
                                <option value="">Select a reason</option>
                                <option value="fake_listing">Fake listing</option>
                                <option value="incorrect_information">Incorrect information</option>
                                <option value="fraud">Fraud or suspicious activity</option>
                                <option value="inappropriate_content">Inappropriate content</option>
                                <option value="other">Other</option>
                            </select>

                            <textarea name="description" rows="3"
                                      placeholder="Tell us more (optional)"
                                      class="w-full border border-[#deded5] px-4 py-3"></textarea>

                            <button type="submit"
                                    class="bg-[#8a5944] text-white px-5 py-3 font-semibold">
                                Submit Report
                            </button>
                        </form>
                    </details>
                @endauth
            </section>

        </div>

        {{-- Booking Panel --}}
        <aside>
            <div class="bg-white border border-[#e5e3d9] p-6 sticky top-6">

                <p class="text-xs font-bold tracking-widest text-[#a27651] uppercase">
                    RENTAL PRICE
                </p>

                <div class="mt-3">
                    <x-rentio-price
                        :amount="$property->price"
                        :period="$property->rental_type"
                        size="text-2xl"
                    />
                </div>

                <div class="border-t border-[#eeece5] my-6"></div>

                <h3 class="text-lg font-bold text-[#29382e]">
                    Interested in this property?
                </h3>

                <p class="text-sm text-[#858980] mt-2 leading-6">
                    Send a booking request or contact the owner to learn more.
                </p>

                @auth
                    <form action="{{ route('bookings.store', $property->id) }}"
                          method="POST"
                          class="mt-6 space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-bold text-[#555d53] mb-2">
                                CHECK-IN
                            </label>
                            <input type="date"
                                   name="check_in"
                                   min="{{ now()->toDateString() }}"
                                   required
                                   class="w-full border border-[#deded5] px-3 py-3 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#555d53] mb-2">
                                CHECK-OUT
                            </label>
                            <input type="date"
                                   name="check_out"
                                   min="{{ now()->addDay()->toDateString() }}"
                                   required
                                   class="w-full border border-[#deded5] px-3 py-3 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#555d53] mb-2">
                                NUMBER OF GUESTS
                            </label>
                            <input type="number"
                                   name="guests"
                                   min="1"
                                   value="1"
                                   required
                                   class="w-full border border-[#deded5] px-3 py-3 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#555d53] mb-2">
                                MESSAGE TO OWNER
                            </label>
                            <textarea name="message"
                                      rows="3"
                                      placeholder="Introduce yourself or ask a question"
                                      class="w-full border border-[#deded5] px-3 py-3 text-sm"></textarea>
                        </div>

                        <button type="submit"
                                class="w-full bg-[#1c6b50] text-white py-3.5 font-bold hover:bg-[#154d3b] transition">
                            Request Booking
                        </button>
                    </form>

                    <div class="border-t border-[#eeece5] mt-6 pt-5">
                        <h4 class="font-bold text-sm text-[#29382e]">
                            Have a question?
                        </h4>

                        <form action="{{ route('inquiries.store', $property->id) }}"
                              method="POST"
                              class="mt-3 space-y-3">
                            @csrf

                            <input type="text"
                                   name="subject"
                                   placeholder="Subject"
                                   class="w-full border border-[#deded5] px-3 py-3 text-sm">

                            <textarea name="message"
                                      rows="3"
                                      required
                                      placeholder="Write your message..."
                                      class="w-full border border-[#deded5] px-3 py-3 text-sm"></textarea>

                            <button type="submit"
                                    class="w-full border border-[#1c6b50] text-[#1c6b50] py-3 text-sm font-bold hover:bg-[#edf3ee]">
                                Contact Owner
                            </button>
                        </form>
                    </div>

                @else
                    <div class="mt-6">
                        <a href="{{ route('login') }}"
                           class="block text-center bg-[#1c6b50] text-white py-3.5 font-bold hover:bg-[#154d3b]">
                            Log in to Book
                        </a>

                        <p class="text-center text-xs text-[#858980] mt-3">
                            New to Rentio?
                            <a href="{{ route('register') }}"
                               class="text-[#1c6b50] font-bold hover:underline">
                                Create an account
                            </a>
                        </p>
                    </div>
                @endauth

                <div class="border-t border-[#eeece5] mt-6 pt-5 space-y-3 text-sm">

                    @if($property->security_deposit)
                        <div class="flex justify-between gap-3">
                            <span class="text-[#858980]">Security deposit</span>
                            <span class="font-semibold text-[#29382e]">
                                Rs. {{ number_format((float) $property->security_deposit) }}
                            </span>
                        </div>
                    @endif

                    @if($property->advance_rent)
                        <div class="flex justify-between gap-3">
                            <span class="text-[#858980]">Advance rent</span>
                            <span class="font-semibold text-[#29382e]">
                                Rs. {{ number_format((float) $property->advance_rent) }}
                            </span>
                        </div>
                    @endif

                </div>

            </div>
        </aside>

    </div>

</div>

@endsection

@push('styles')
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mapElement = document.getElementById('property-map');

            if (!mapElement || typeof L === 'undefined') return;

            const lat = parseFloat(mapElement.dataset.lat);
            const lng = parseFloat(mapElement.dataset.lng);

            if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;

            const map = L.map(mapElement).setView([lat, lng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            L.marker([lat, lng]).addTo(map);
        });
    </script>
@endpush
