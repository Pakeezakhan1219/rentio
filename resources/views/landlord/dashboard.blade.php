
@extends('layouts.landlord')

@section('title', 'Landlord Dashboard | Rentio')

@section('content')

<div class="space-y-8">

    {{-- PAGE HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-medium text-[#39765A]">
                LANDLORD OVERVIEW
            </p>

            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-[#25352A]">
                Welcome back, {{ auth()->user()->name }}.
            </h1>

            <p class="mt-2 text-sm text-[#858C85]">
                Here's what's happening with your rental properties.
            </p>
        </div>

        <a href="{{ route('landlord.properties.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-[#285B43] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#1D4633]">
            <span class="text-lg">+</span>
            Add a property
        </a>
    </div>


    {{-- STATISTICS --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <div class="border border-[#E5E7E0] bg-white p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-[#858C85]">Total properties</p>
                <span class="text-xl text-[#39765A]">⌂</span>
            </div>

            <p class="mt-4 text-3xl font-semibold text-[#26352B]">
                {{ $stats['total_properties'] ?? 0 }}
            </p>

            <p class="mt-2 text-xs text-[#929991]">
                Properties you've listed
            </p>
        </div>

        <div class="border border-[#E5E7E0] bg-white p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-[#858C85]">Approved listings</p>
                <span class="text-xl text-[#39765A]">✓</span>
            </div>

            <p class="mt-4 text-3xl font-semibold text-[#26352B]">
                {{ $stats['approved_properties'] ?? 0 }}
            </p>

            <p class="mt-2 text-xs text-[#929991]">
                Visible to renters
            </p>
        </div>

        <div class="border border-[#E5E7E0] bg-white p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-[#858C85]">Pending approval</p>
                <span class="text-xl text-[#B78A3D]">◷</span>
            </div>

            <p class="mt-4 text-3xl font-semibold text-[#26352B]">
                {{ $stats['pending_properties'] ?? 0 }}
            </p>

            <p class="mt-2 text-xs text-[#929991]">
                Awaiting admin review
            </p>
        </div>

        <div class="border border-[#E5E7E0] bg-white p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-[#858C85]">Total bookings</p>
                <span class="text-xl text-[#39765A]">▤</span>
            </div>

            <p class="mt-4 text-3xl font-semibold text-[#26352B]">
                {{ $stats['total_bookings'] ?? 0 }}
            </p>

            <p class="mt-2 text-xs text-[#929991]">
                Booking requests received
            </p>
        </div>

        <div class="border border-[#E5E7E0] bg-white p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-[#858C85]">Pending bookings</p>
                <span class="text-xl text-[#B78A3D]">◷</span>
            </div>

            <p class="mt-4 text-3xl font-semibold text-[#26352B]">
                {{ $stats['pending_bookings'] ?? 0 }}
            </p>

            <p class="mt-2 text-xs text-[#929991]">
                Require your attention
            </p>
        </div>

        <div class="border border-[#E5E7E0] bg-white p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-[#858C85]">New inquiries</p>
                <span class="text-xl text-[#39765A]">✉</span>
            </div>

            <p class="mt-4 text-3xl font-semibold text-[#26352B]">
                {{ $stats['new_inquiries'] ?? 0 }}
            </p>

            <p class="mt-2 text-xs text-[#929991]">
                Messages from potential renters
            </p>
        </div>

    </div>


    {{-- QUICK ACTIONS --}}
    <section>
        <div class="mb-4">
            <h2 class="text-xl font-semibold text-[#26352B]">
                Manage your account
            </h2>
            <p class="mt-1 text-sm text-[#858C85]">
                Quick access to your landlord tools.
            </p>
        </div>

        <div class="grid gap-4 md:grid-cols-3">

            <a href="{{ route('landlord.properties.index') }}"
               class="group border border-[#E5E7E0] bg-white p-5 transition hover:border-[#39765A]">
                <span class="text-sm font-semibold text-[#285B43]">01 / LISTINGS</span>
                <h3 class="mt-4 text-lg font-semibold text-[#26352B]">
                    My properties
                </h3>
                <p class="mt-2 text-sm text-[#858C85]">
                    View, edit and manage your rental listings.
                </p>
                <p class="mt-5 text-sm font-semibold text-[#39765A]">
                    Manage properties →
                </p>
            </a>

            <a href="{{ route('landlord.bookings.index') }}"
               class="group border border-[#E5E7E0] bg-white p-5 transition hover:border-[#39765A]">
                <span class="text-sm font-semibold text-[#285B43]">02 / BOOKINGS</span>
                <h3 class="mt-4 text-lg font-semibold text-[#26352B]">
                    Booking requests
                </h3>
                <p class="mt-2 text-sm text-[#858C85]">
                    Review requests and respond to potential renters.
                </p>
                <p class="mt-5 text-sm font-semibold text-[#39765A]">
                    View bookings →
                </p>
            </a>

            <a href="{{ route('landlord.inquiries.index') }}"
               class="group border border-[#E5E7E0] bg-white p-5 transition hover:border-[#39765A]">
                <span class="text-sm font-semibold text-[#285B43]">03 / MESSAGES</span>
                <h3 class="mt-4 text-lg font-semibold text-[#26352B]">
                    Inquiries
                </h3>
                <p class="mt-2 text-sm text-[#858C85]">
                    Read and manage messages from interested renters.
                </p>
                <p class="mt-5 text-sm font-semibold text-[#39765A]">
                    View inquiries →
                </p>
            </a>

        </div>
    </section>


    {{-- RECENT PROPERTIES --}}
    <section class="border border-[#E5E7E0] bg-white">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#ECEDE8] px-6 py-5">
            <div>
                <h2 class="text-lg font-semibold text-[#26352B]">
                    Your recent properties
                </h2>
                <p class="mt-1 text-sm text-[#858C85]">
                    A quick look at your latest listings.
                </p>
            </div>

            <a href="{{ route('landlord.properties.index') }}"
               class="text-sm font-semibold text-[#39765A] hover:underline">
                View all →
            </a>
        </div>

        @forelse($recentProperties as $property)
            <div class="flex flex-col justify-between gap-4 border-b border-[#ECEDE8] px-6 py-5 last:border-b-0 sm:flex-row sm:items-center">

                <div>
                    <h3 class="font-semibold text-[#26352B]">
                        {{ $property->title }}
                    </h3>

                    <p class="mt-1 text-sm text-[#858C85]">
                        {{ $property->city }} · {{ ucfirst($property->property_type) }}
                    </p>

                    <p class="mt-2 text-sm font-semibold text-[#285B43]">
                        Rs. {{ number_format($property->price) }}
                        / {{ rtrim($property->rental_type, 'ly') }}
                    </p>
                </div>

                <div class="flex items-center gap-4">
                    @php
                        $statusClasses = [
                            'approved' => 'bg-green-50 text-green-700',
                            'pending' => 'bg-amber-50 text-amber-700',
                            'rejected' => 'bg-red-50 text-red-700',
                            'rented' => 'bg-blue-50 text-blue-700',
                            'inactive' => 'bg-gray-100 text-gray-600',
                        ];
                    @endphp

                    <span class="px-3 py-1 text-xs font-semibold {{ $statusClasses[$property->status] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ ucfirst($property->status) }}
                    </span>

                    <a href="{{ route('landlord.properties.edit', $property) }}"
                       class="text-sm font-semibold text-[#39765A] hover:underline">
                        Edit
                    </a>
                </div>

            </div>
        @empty
            <div class="px-6 py-12 text-center">
                <h3 class="font-semibold text-[#26352B]">
                    No properties listed yet
                </h3>
                <p class="mt-2 text-sm text-[#858C85]">
                    Add your first property to start receiving booking requests.
                </p>
                <a href="{{ route('landlord.properties.create') }}"
                   class="mt-5 inline-block bg-[#285B43] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1D4633]">
                    Add your first property
                </a>
            </div>
        @endforelse

    </section>


    {{-- RECENT BOOKINGS --}}
    <section class="border border-[#E5E7E0] bg-white">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#ECEDE8] px-6 py-5">
            <div>
                <h2 class="text-lg font-semibold text-[#26352B]">
                    Recent booking requests
                </h2>
                <p class="mt-1 text-sm text-[#858C85]">
                    Keep track of your latest booking activity.
                </p>
            </div>

            <a href="{{ route('landlord.bookings.index') }}"
               class="text-sm font-semibold text-[#39765A] hover:underline">
                View all →
            </a>
        </div>

        @forelse($recentBookings as $booking)
            <div class="flex flex-col justify-between gap-3 border-b border-[#ECEDE8] px-6 py-5 last:border-b-0 sm:flex-row sm:items-center">

                <div>
                    <h3 class="font-semibold text-[#26352B]">
                        {{ $booking->property->title ?? 'Property unavailable' }}
                    </h3>

                    <p class="mt-1 text-sm text-[#858C85]">
                        Requested by {{ $booking->user->name ?? 'Unknown user' }}
                    </p>

                    <p class="mt-1 text-xs text-[#929991]">
                        {{ $booking->check_in?->format('d M Y') }}
                        –
                        {{ $booking->check_out?->format('d M Y') }}
                    </p>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-sm font-semibold text-[#285B43]">
                        Rs. {{ number_format($booking->total_amount) }}
                    </span>

                    <a href="{{ route('landlord.bookings.show', $booking) }}"
                       class="text-sm font-semibold text-[#39765A] hover:underline">
                        Review →
                    </a>
                </div>

            </div>
        @empty
            <div class="px-6 py-12 text-center">
                <p class="font-semibold text-[#26352B]">
                    No booking requests yet
                </p>
                <p class="mt-2 text-sm text-[#858C85]">
                    New requests will appear here when someone books your property.
                </p>
            </div>
        @endforelse

    </section>

</div>

@endsection
