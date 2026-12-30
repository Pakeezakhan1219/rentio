@extends('layouts.market')

@section('title', 'Booking Details | Rentio')

@section('content')

<div class="min-h-screen bg-[#F7F6F0] py-12">

    <div class="max-w-5xl mx-auto px-6">

        {{-- Back Link --}}
        <a href="{{ route('bookings.index') }}"
           class="text-sm text-[#0F8A5F] hover:underline">
            ← Back to My Bookings
        </a>

        {{-- Page Header --}}
        <div class="mt-7 mb-8">
            <p class="text-sm uppercase tracking-widest text-[#0F8A5F] font-semibold">
                Booking #{{ $booking->id }}
            </p>

            <h1 class="text-3xl font-semibold text-[#252923] mt-2">
                Booking Details
            </h1>

            <p class="text-gray-500 mt-2">
                Review your rental booking information.
            </p>
        </div>

        {{-- Booking Status --}}
        @php
            $statusStyles = [
                'pending' => 'bg-amber-50 text-amber-700',
                'approved' => 'bg-green-50 text-green-700',
                'rejected' => 'bg-red-50 text-red-700',
                'cancelled' => 'bg-gray-100 text-gray-600',
                'completed' => 'bg-blue-50 text-blue-700',
            ];
        @endphp

        <div class="bg-white border border-[#E8E6DC] rounded-xl p-6 mb-6">

            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">

                <div>
                    <p class="text-sm text-gray-400">Current booking status</p>

                    <span class="inline-block mt-2 px-4 py-2 rounded-full text-sm font-semibold uppercase
                        {{ $statusStyles[$booking->status] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ $booking->status }}
                    </span>
                </div>

                <div>
                    <p class="text-sm text-gray-400">Booking submitted</p>
                    <p class="font-medium text-[#252923] mt-1">
                        {{ $booking->created_at->format('d M Y, h:i A') }}
                    </p>
                </div>

            </div>

        </div>

        {{-- Property Information --}}
        <div class="bg-white border border-[#E8E6DC] rounded-xl overflow-hidden mb-6">

            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-[#252923]">
                    Property Information
                </h2>
            </div>

            <div class="p-6 flex flex-col md:flex-row gap-6">

                <div class="w-full md:w-72 h-52 rounded-lg overflow-hidden bg-[#EEEDE5] flex-shrink-0">

                    @if($booking->property->images->isNotEmpty())
                        <img
                            src="{{ asset('storage/' . $booking->property->images->first()->image_path) }}"
                            alt="{{ $booking->property->title }}"
                            class="w-full h-full object-cover">
                    @else
                        <div class="h-full flex items-center justify-center text-gray-400">
                            No image available
                        </div>
                    @endif

                </div>

                <div>
                    <h3 class="text-xl font-semibold text-[#252923]">
                        {{ $booking->property->title }}
                    </h3>

                    <p class="text-gray-500 mt-2">
                        {{ $booking->property->area }},
                        {{ $booking->property->city }}
                    </p>

                    <p class="text-[#0F8A5F] font-semibold mt-4">
                        Rs. {{ number_format($booking->property->price) }}
                        / {{ $booking->property->rental_type }}
                    </p>

                    <a href="{{ route('properties.show', $booking->property->slug) }}"
                       class="inline-block mt-5 text-sm font-semibold text-[#0F8A5F] hover:underline">
                        View Property →
                    </a>
                </div>

            </div>

        </div>

        {{-- Booking Information --}}
        <div class="bg-white border border-[#E8E6DC] rounded-xl p-6 mb-6">

            <h2 class="text-lg font-semibold text-[#252923] mb-6">
                Rental Information
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-7">

                <div>
                    <p class="text-sm text-gray-400">Check-in Date</p>
                    <p class="font-medium mt-1">
                        {{ \Carbon\Carbon::parse($booking->check_in)->format('d F Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-400">Check-out Date</p>
                    <p class="font-medium mt-1">
                        {{ \Carbon\Carbon::parse($booking->check_out)->format('d F Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-400">Number of Guests</p>
                    <p class="font-medium mt-1">
                        {{ $booking->guests }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-400">Total Amount</p>
                    <p class="text-xl font-semibold text-[#0F8A5F] mt-1">
                        Rs. {{ number_format($booking->total_amount) }}
                    </p>
                </div>

            </div>

            @if($booking->message)
                <div class="mt-7 pt-6 border-t border-gray-100">
                    <p class="text-sm text-gray-400 mb-2">Your Message</p>
                    <p class="text-gray-700">{{ $booking->message }}</p>
                </div>
            @endif

            @if($booking->owner_response)
                <div class="mt-7 pt-6 border-t border-gray-100">
                    <p class="text-sm text-gray-400 mb-2">Landlord's Response</p>
                    <p class="text-gray-700">{{ $booking->owner_response }}</p>
                </div>
            @endif

        </div>

        {{-- Cancel Booking --}}
        @if(in_array($booking->status, ['pending', 'approved']))
            <div class="flex justify-end">

                <form action="{{ route('bookings.destroy', $booking) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to cancel this booking?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="border border-red-300 text-red-600 px-6 py-3 rounded-lg hover:bg-red-50 transition">
                        Cancel Booking
                    </button>

                </form>

            </div>
        @endif

    </div>

</div>

@endsection