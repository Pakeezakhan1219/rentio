@extends('layouts.landlord')

@section('title', $property->title . ' | Rentio')

@section('content')
<section class="min-h-screen bg-[#F7F6F0] px-6 py-10">
    <div class="mx-auto max-w-7xl">

        <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('landlord.properties.index') }}"
               class="text-sm font-semibold text-[#285B43] hover:underline">
                ← Back to My Properties
            </a>

            <a href="{{ route('landlord.properties.edit', $property) }}"
               class="rounded-lg bg-[#285B43] px-6 py-3 font-semibold text-white hover:bg-[#1D4532]">
                Edit Property
            </a>
        </div>

        <x-flash-message />

        @php
            $statusStyles = [
                'pending' => 'bg-amber-50 text-amber-700',
                'approved' => 'bg-green-50 text-green-700',
                'rejected' => 'bg-red-50 text-red-700',
                'rented' => 'bg-blue-50 text-blue-700',
                'inactive' => 'bg-gray-100 text-gray-600',
            ];
        @endphp

        {{-- Heading --}}
        <div class="mb-7">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="font-serif text-3xl text-[#252923] md:text-4xl">
                    {{ $property->title }}
                </h1>

                <span class="rounded-full px-4 py-2 text-xs font-semibold uppercase
                    {{ $statusStyles[$property->status] ?? 'bg-gray-100 text-gray-600' }}">
                    {{ $property->status }}
                </span>
            </div>

            <p class="mt-3 text-gray-500">
                {{ $property->area }}, {{ $property->city }}
            </p>
        </div>

        {{-- Images --}}
        <div class="mb-8 grid gap-4 md:grid-cols-2">
            @forelse($property->images as $image)
                <div class="h-72 overflow-hidden rounded-xl bg-[#EEEDE5]">
                    <img src="{{ asset('storage/' . $image->image_path) }}"
                         alt="{{ $property->title }}"
                         class="h-full w-full object-cover">
                </div>
            @empty
                <div class="flex h-72 items-center justify-center rounded-xl bg-white text-gray-400">
                    No property images available.
                </div>
            @endforelse
        </div>

        <div class="grid gap-7 lg:grid-cols-3">

            {{-- Main Details --}}
            <div class="space-y-7 lg:col-span-2">

                <div class="rounded-xl border border-[#E8E6DC] bg-white p-6">
                    <h2 class="mb-4 font-serif text-2xl text-[#285B43]">
                        About this property
                    </h2>

                    <p class="whitespace-pre-line leading-8 text-gray-600">
                        {{ $property->description }}
                    </p>
                </div>

                <div class="rounded-xl border border-[#E8E6DC] bg-white p-6">
                    <h2 class="mb-6 font-serif text-2xl text-[#285B43]">
                        Property Details
                    </h2>

                    <div class="grid grid-cols-2 gap-6 sm:grid-cols-3">

                        <div>
                            <p class="text-sm text-gray-400">Property Type</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ ucfirst($property->property_type) }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-400">Bedrooms</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $property->bedrooms ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-400">Bathrooms</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $property->bathrooms ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-400">Area Size</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $property->area_size ?? 'N/A' }}
                                {{ $property->area_unit }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-400">Furnishing</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $property->furnished ? 'Furnished' : 'Unfurnished' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-400">Rental Period</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ ucfirst($property->rental_type) }}
                            </p>
                        </div>

                    </div>
                </div>

                {{-- Amenities --}}
                <div class="rounded-xl border border-[#E8E6DC] bg-white p-6">
                    <h2 class="mb-5 font-serif text-2xl text-[#285B43]">
                        Amenities
                    </h2>

                    @forelse($property->amenities as $amenity)
                        <span class="mb-2 mr-2 inline-block rounded-full bg-[#F1F3EC] px-4 py-2 text-sm text-[#285B43]">
                            {{ $amenity->name }}
                        </span>
                    @empty
                        <p class="text-sm text-gray-400">
                            No amenities added.
                        </p>
                    @endforelse
                </div>

            </div>

            {{-- Pricing and Location --}}
            <div class="space-y-6">

                <div class="rounded-xl border border-[#E8E6DC] bg-white p-6">
                    <h2 class="mb-5 font-serif text-2xl text-[#285B43]">
                        Rental Pricing
                    </h2>

                    <p class="text-sm text-gray-400">Rental Price</p>
                    <p class="mt-1 text-2xl font-bold text-[#285B43]">
                        Rs. {{ number_format($property->price) }}
                    </p>
                    <p class="text-sm text-gray-400">
                        Per {{ $property->rental_type }}
                    </p>

                    <div class="mt-6 space-y-4 border-t border-gray-100 pt-5">
                        <div>
                            <p class="text-sm text-gray-400">Security Deposit</p>
                            <p class="mt-1 font-semibold">
                                Rs. {{ number_format($property->security_deposit ?? 0) }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-400">Advance Rent</p>
                            <p class="mt-1 font-semibold">
                                Rs. {{ number_format($property->advance_rent ?? 0) }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-[#E8E6DC] bg-white p-6">
                    <h2 class="mb-5 font-serif text-2xl text-[#285B43]">
                        Location
                    </h2>

                    <p class="font-semibold text-gray-800">{{ $property->city }}</p>
                    <p class="mt-1 text-gray-500">{{ $property->area }}</p>

                    @if($property->address)
                        <p class="mt-3 text-sm leading-6 text-gray-500">
                            {{ $property->address }}
                        </p>
                    @endif
                </div>

                <div class="rounded-xl border border-[#E8E6DC] bg-white p-6">
                    <p class="text-sm text-gray-400">Listed on</p>
                    <p class="mt-1 font-semibold text-gray-800">
                        {{ $property->created_at->format('d M Y') }}
                    </p>
                </div>

            </div>
        </div>

    </div>
</section>
@endsection