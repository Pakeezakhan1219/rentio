@extends('layouts.market')

@section('title', 'My Bookings | Rentio')

@section('content')

<div class="min-h-screen bg-[#F7F6F0] py-12">
    <div class="max-w-7xl mx-auto px-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10">
            <div>
                <p class="text-sm text-[#0F8A5F] font-semibold uppercase tracking-widest mb-2">
                    Your account
                </p>

                <h1 class="text-3xl md:text-4xl font-semibold text-[#252923]">
                    My Bookings
                </h1>

                <p class="text-gray-500 mt-2">
                    Keep track of your rental requests and booking status.
                </p>
            </div>

            <a href="{{ route('properties.index') }}"
               class="inline-flex items-center justify-center bg-[#0F8A5F] text-white px-6 py-3 rounded-lg hover:bg-[#096B49] transition">
                Explore Properties →
            </a>
        </div>

        {{-- Booking List --}}
        @forelse($bookings as $booking)

            <div class="bg-white border border-[#E8E6DC] rounded-xl p-5 md:p-6 mb-5">

                <div class="flex flex-col md:flex-row gap-6">

                    {{-- Property Image --}}
                    <div class="w-full md:w-64 h-48 bg-[#EEEDE5] rounded-lg overflow-hidden flex-shrink-0">
                        @if($booking->property->images->isNotEmpty())
                            <img
                                src="{{ asset('storage/' . $booking->property->images->first()->image_path) }}"
                                alt="{{ $booking->property->title }}"
                                class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                No image available
                            </div>
                        @endif
                    </div>

                    {{-- Booking Details --}}
                    <div class="flex-1">

                        <div class="flex flex-col sm:flex-row sm:justify-between gap-3">

                            <div>
                                <p class="text-xs uppercase tracking-wider text-gray-400 mb-1">
                                    Booking #{{ $booking->id }}
                                </p>

                                <h2 class="text-xl font-semibold text-[#252923]">
                                    {{ $booking->property->title }}
                                </h2>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $booking->property->area }},
                                    {{ $booking->property->city }}
                                </p>
                            </div>

                            @php
                                $statusStyles = [
                                    'pending' => 'bg-amber-50 text-amber-700',
                                    'approved' => 'bg-green-50 text-green-700',
                                    'rejected' => 'bg-red-50 text-red-700',
                                    'cancelled' => 'bg-gray-100 text-gray-600',
                                    'completed' => 'bg-blue-50 text-blue-700',
                                ];
                            @endphp

                            <span class="h-fit px-4 py-2 rounded-full text-xs font-semibold uppercase
                                {{ $statusStyles[$booking->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $booking->status }}
                            </span>

                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-5 mt-7">

                            <div>
                                <p class="text-xs text-gray-400 mb-1">Check-in</p>
                                <p class="font-medium text-[#252923]">
                                    {{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400 mb-1">Check-out</p>
                                <p class="font-medium text-[#252923]">
                                    {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400 mb-1">Total Amount</p>
                                <p class="font-semibold text-[#0F8A5F]">
                                    Rs. {{ number_format($booking->total_amount) }}
                                </p>
                            </div>

                        </div>

                        <div class="flex justify-end mt-6 pt-5 border-t border-gray-100">

                            <a href="{{ route('bookings.show', $booking) }}"
                               class="text-sm font-semibold text-[#0F8A5F] hover:text-[#096B49]">
                                View Booking Details →
                            </a>

                        </div>

                    </div>
                </div>
            </div>

        @empty

            <div class="bg-white border border-[#E8E6DC] rounded-xl py-20 px-6 text-center">

                <div class="text-5xl mb-5">⌂</div>

                <h2 class="text-xl font-semibold text-[#252923]">
                    No bookings yet
                </h2>

                <p class="text-gray-500 mt-2 mb-7">
                    You haven't booked a property yet. Find a place that feels like home.
                </p>

                <a href="{{ route('properties.index') }}"
                   class="inline-block bg-[#0F8A5F] text-white px-7 py-3 rounded-lg hover:bg-[#096B49] transition">
                    Browse Properties
                </a>

            </div>

        @endforelse

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $bookings->links() }}
        </div>

    </div>
</div>

@endsection