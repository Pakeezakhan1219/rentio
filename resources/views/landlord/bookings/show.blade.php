
@extends('layouts.landlord')

@section('title', 'Booking Details | Rentio')

@section('content')
<div class="mx-auto max-w-4xl px-6 py-10">

    <a href="{{ route('landlord.bookings.index') }}"
       class="text-sm font-semibold text-[#285B43] hover:underline">
        ← Back to Bookings
    </a>

    <div class="mt-6">
        <p class="text-sm font-medium uppercase tracking-widest text-[#8A927F]">
            Booking Management
        </p>

        <h1 class="mt-2 font-serif text-4xl text-[#285B43]">
            Booking Details
        </h1>

        <p class="mt-2 text-sm text-[#77796F]">
            Booking reference #{{ $booking->id }}
        </p>
    </div>

    <x-flash-message />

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

    <div class="mt-8 rounded-xl border border-[#E8E6DC] bg-white p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">
                    Current Status
                </p>

                <span class="mt-3 inline-block rounded-full px-4 py-2 text-sm font-semibold {{ $statusStyles[$booking->status] ?? 'bg-gray-100 text-gray-600' }}">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>

            <div class="text-right">
                <p class="text-xs text-[#999B92]">Booking submitted</p>
                <p class="mt-1 text-sm font-medium text-[#252923]">
                    {{ $booking->created_at->format('d M Y, h:i A') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Property Information --}}
    <div class="mt-5 rounded-xl border border-[#E8E6DC] bg-white p-6">
        <h2 class="font-serif text-xl text-[#252923]">
            Property Information
        </h2>

        @if($booking->property)
            <div class="mt-5 flex flex-col gap-5 sm:flex-row">

                <div class="h-40 overflow-hidden rounded-lg bg-[#F0F0E9] sm:w-48">
                    @if($booking->property->images->first())
                        <img
                            src="{{ asset('storage/' . $booking->property->images->first()->image_path) }}"
                            alt="{{ $booking->property->title }}"
                            class="h-full w-full object-cover"
                        >
                    @else
                        <div class="flex h-full items-center justify-center text-sm text-[#999B92]">
                            No image available
                        </div>
                    @endif
                </div>

                <div class="flex-1">
                    <h3 class="font-semibold text-[#285B43]">
                        {{ $booking->property->title }}
                    </h3>

                    <p class="mt-2 text-sm text-[#77796F]">
                        {{ $booking->property->area }},
                        {{ $booking->property->city }}
                    </p>

                    <p class="mt-3 text-lg font-semibold text-[#252923]">
                        Rs. {{ number_format($booking->property->price) }}
                        <span class="text-sm font-normal text-[#77796F]">
                            / {{ $booking->property->rental_type }}
                        </span>
                    </p>

                    <a href="{{ route('properties.show', $booking->property->slug) }}"
                       target="_blank"
                       class="mt-4 inline-block text-sm font-semibold text-[#285B43] hover:underline">
                        View Property →
                    </a>
                </div>
            </div>
        @else
            <p class="mt-3 text-sm text-[#77796F]">
                This property is no longer available.
            </p>
        @endif
    </div>

    {{-- Tenant Information --}}
    <div class="mt-5 rounded-xl border border-[#E8E6DC] bg-white p-6">
        <h2 class="font-serif text-xl text-[#252923]">
            Tenant Information
        </h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">
                    Tenant Name
                </p>
                <p class="mt-1 font-semibold text-[#252923]">
                    {{ $booking->user->name ?? 'Unknown tenant' }}
                </p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">
                    Email Address
                </p>
                <p class="mt-1 font-semibold text-[#252923]">
                    {{ $booking->user->email ?? 'Not available' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Booking Information --}}
    <div class="mt-5 rounded-xl border border-[#E8E6DC] bg-white p-6">
        <h2 class="font-serif text-xl text-[#252923]">
            Reservation Information
        </h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">
                    Check-in
                </p>
                <p class="mt-1 font-semibold text-[#252923]">
                    {{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}
                </p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">
                    Check-out
                </p>
                <p class="mt-1 font-semibold text-[#252923]">
                    {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}
                </p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">
                    Number of Guests
                </p>
                <p class="mt-1 font-semibold text-[#252923]">
                    {{ $booking->guests }}
                </p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">
                    Total Amount
                </p>
                <p class="mt-1 text-xl font-semibold text-[#285B43]">
                    Rs. {{ number_format($booking->total_amount) }}
                </p>
            </div>
        </div>

        @if($booking->message)
            <div class="mt-6 border-t border-[#E8E6DC] pt-5">
                <p class="text-xs uppercase tracking-wider text-[#999B92]">
                    Tenant's Message
                </p>
                <p class="mt-2 whitespace-pre-line text-sm leading-7 text-[#55594F]">
                    {{ $booking->message }}
                </p>
            </div>
        @endif
    </div>

    {{-- Landlord Response --}}
    @if($booking->owner_response)
        <div class="mt-5 rounded-xl border border-[#DCE8DC] bg-[#F1F5EF] p-6">
            <h2 class="font-serif text-xl text-[#285B43]">
                Your Response
            </h2>

            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-[#285B43]">
                {{ $booking->owner_response }}
            </p>
        </div>
    @endif

    {{-- Booking Actions --}}
    @if(in_array($booking->status, ['pending', 'approved']))
        <div class="mt-5 rounded-xl border border-[#E8E6DC] bg-white p-6">
            <h2 class="font-serif text-xl text-[#252923]">
                Manage This Booking
            </h2>

            <p class="mt-2 text-sm text-[#77796F]">
                Update the status of this tenant's booking request.
            </p>

            <form method="POST"
                  action="{{ route('landlord.bookings.update', $booking) }}"
                  class="mt-5 space-y-4">

                @csrf
                @method('PATCH')

                <div>
                    <label for="status" class="mb-2 block text-sm font-semibold text-[#252923]">
                        Booking Status
                    </label>

                    <select name="status" id="status" required
                            class="w-full rounded-lg border border-[#DADDD3] px-4 py-3 text-sm focus:border-[#285B43] focus:ring-[#285B43]">
                        <option value="approved" @selected($booking->status === 'approved')>
                            Approve Booking
                        </option>

                        <option value="rejected">
                            Reject Booking
                        </option>

                        @if($booking->status === 'approved')
                            <option value="completed">
                                Mark as Completed
                            </option>
                        @endif
                    </select>

                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="owner_response"
                           class="mb-2 block text-sm font-semibold text-[#252923]">
                        Response to Tenant (Optional)
                    </label>

                    <textarea
                        name="owner_response"
                        id="owner_response"
                        rows="4"
                        placeholder="Write a message for the tenant..."
                        class="w-full rounded-lg border border-[#DADDD3] px-4 py-3 text-sm focus:border-[#285B43] focus:ring-[#285B43]"
                    >{{ old('owner_response', $booking->owner_response) }}</textarea>

                    @error('owner_response')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="rounded-lg bg-[#285B43] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#1F4935]">
                    Update Booking
                </button>

            </form>
        </div>
    @endif

</div>
@endsection
