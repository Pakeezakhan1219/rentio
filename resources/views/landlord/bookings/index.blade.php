
@extends('layouts.landlord')

@section('title', 'Booking Requests | Rentio')

@section('content')
<div class="mx-auto max-w-7xl px-6 py-10">

    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm font-medium uppercase tracking-widest text-[#8A927F]">
                Rental Management
            </p>
            <h1 class="mt-2 font-serif text-4xl text-[#285B43]">
                Booking Requests
            </h1>
            <p class="mt-2 text-sm text-[#77796F]">
                Review and manage booking requests for your properties.
            </p>
        </div>

        <a href="{{ route('landlord.dashboard') }}"
           class="rounded-lg border border-[#DADDD3] px-5 py-3 text-sm font-semibold text-[#285B43] hover:bg-[#F0F2EB]">
            Back to Dashboard
        </a>
    </div>

    <x-flash-message />

    @if($bookings->count())
        <div class="overflow-hidden rounded-xl border border-[#E8E6DC] bg-white">

            <div class="border-b border-[#E8E6DC] px-6 py-5">
                <h2 class="font-serif text-xl text-[#252923]">
                    Received Bookings
                </h2>
                <p class="mt-1 text-sm text-[#77796F]">
                    {{ $bookings->total() }} total booking requests
                </p>
            </div>

            <div class="divide-y divide-[#EEEDE7]">
                @foreach($bookings as $booking)
                    <div class="flex flex-col gap-5 px-6 py-6 md:flex-row md:items-center">

                        {{-- Property Image --}}
                        <div class="h-24 w-full shrink-0 overflow-hidden rounded-lg bg-[#F0F0E9] md:w-32">
                            @if($booking->property && $booking->property->images->first())
                                <img
                                    src="{{ asset('storage/' . $booking->property->images->first()->image_path) }}"
                                    alt="{{ $booking->property->title }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <div class="flex h-full items-center justify-center text-sm text-[#999B92]">
                                    No image
                                </div>
                            @endif
                        </div>

                        {{-- Booking Details --}}
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-3">
                                <h3 class="font-semibold text-[#252923]">
                                    {{ $booking->property->title ?? 'Property unavailable' }}
                                </h3>

                                @php
                                    $statusStyles = [
                                        'pending' => 'bg-amber-50 text-amber-700',
                                        'approved' => 'bg-green-50 text-green-700',
                                        'rejected' => 'bg-red-50 text-red-700',
                                        'cancelled' => 'bg-gray-100 text-gray-600',
                                        'completed' => 'bg-blue-50 text-blue-700',
                                    ];
                                @endphp

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$booking->status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>

                            <p class="mt-1 text-sm text-[#77796F]">
                                Requested by {{ $booking->user->name ?? 'Unknown tenant' }}
                            </p>

                            <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-sm text-[#66685F]">
                                <span>
                                    Check-in:
                                    {{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}
                                </span>

                                <span>
                                    Check-out:
                                    {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}
                                </span>

                                <span>
                                    Guests: {{ $booking->guests }}
                                </span>
                            </div>

                            <p class="mt-2 text-sm font-semibold text-[#285B43]">
                                Rs. {{ number_format($booking->total_amount) }}
                            </p>
                        </div>

                        {{-- Action --}}
                        <div class="shrink-0">
                            <a href="{{ route('landlord.bookings.show', $booking) }}"
                               class="inline-flex items-center rounded-lg bg-[#285B43] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1F4935]">
                                View Booking →
                            </a>
                        </div>

                    </div>
                @endforeach
            </div>

            <div class="border-t border-[#E8E6DC] px-6 py-5">
                {{ $bookings->links() }}
            </div>

        </div>
    @else
        <div class="rounded-xl border border-dashed border-[#DADDD3] bg-white px-6 py-16 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#EEF3EC] text-2xl text-[#285B43]">
                ♧
            </div>

            <h2 class="mt-5 font-serif text-2xl text-[#252923]">
                No booking requests yet
            </h2>

            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[#77796F]">
                When tenants request bookings for your properties, they will appear here.
            </p>

            <a href="{{ route('landlord.properties.index') }}"
               class="mt-6 inline-block rounded-lg bg-[#285B43] px-6 py-3 text-sm font-semibold text-white hover:bg-[#1F4935]">
                View My Properties
            </a>
        </div>
    @endif

</div>
@endsection
