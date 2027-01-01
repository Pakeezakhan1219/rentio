
@extends('layouts.landlord')

@section('title', 'Inquiry Details | Rentio')

@section('content')
<div class="mx-auto max-w-4xl px-6 py-10">

    <a href="{{ route('landlord.inquiries.index') }}"
       class="text-sm font-semibold text-[#285B43] hover:underline">
        ← Back to Inquiries
    </a>

    <div class="mt-6">
        <p class="text-sm font-medium uppercase tracking-widest text-[#8A927F]">
            Message Details
        </p>

        <h1 class="mt-2 font-serif text-4xl text-[#285B43]">
            Property Inquiry
        </h1>

        <p class="mt-2 text-sm text-[#77796F]">
            Inquiry #{{ $inquiry->id }}
        </p>
    </div>

    <x-flash-message />

    {{-- Tenant Information --}}
    <div class="mt-8 rounded-xl border border-[#E8E6DC] bg-white p-6">
        <h2 class="font-serif text-xl text-[#252923]">
            Tenant Information
        </h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Name</p>
                <p class="mt-1 font-semibold text-[#252923]">
                    {{ $inquiry->user->name ?? 'Unknown user' }}
                </p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Email</p>
                <p class="mt-1 font-semibold text-[#252923]">
                    {{ $inquiry->user->email ?? 'Not available' }}
                </p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Received On</p>
                <p class="mt-1 font-semibold text-[#252923]">
                    {{ $inquiry->created_at->format('d M Y, h:i A') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Property Information --}}
    <div class="mt-5 rounded-xl border border-[#E8E6DC] bg-white p-6">
        <h2 class="font-serif text-xl text-[#252923]">
            Property Information
        </h2>

        @if($inquiry->property)
            <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="font-semibold text-[#285B43]">
                        {{ $inquiry->property->title }}
                    </h3>

                    <p class="mt-1 text-sm text-[#77796F]">
                        {{ $inquiry->property->area }},
                        {{ $inquiry->property->city }}
                    </p>
                </div>

                <a href="{{ route('properties.show', $inquiry->property->slug) }}"
                   target="_blank"
                   class="text-sm font-semibold text-[#285B43] hover:underline">
                    View Property →
                </a>
            </div>
        @else
            <p class="mt-3 text-sm text-[#77796F]">
                This property is no longer available.
            </p>
        @endif
    </div>

    {{-- Tenant Message --}}
    <div class="mt-5 rounded-xl border border-[#E8E6DC] bg-white p-6">
        <h2 class="font-serif text-xl text-[#252923]">
            Tenant's Message
        </h2>

        <div class="mt-4 rounded-lg bg-[#F7F6F0] p-5">
            <p class="whitespace-pre-line text-sm leading-7 text-[#44483F]">{{ $inquiry->message }}</p>
        </div>
    </div>

    <div class="mt-5 rounded-xl border border-[#E8E6DC] bg-white p-6">
        <h2 class="font-serif text-xl text-[#252923]">Reply to this inquiry</h2>
        <form method="POST" action="{{ route('landlord.inquiries.update', $inquiry) }}" class="mt-4 space-y-4">
            @csrf
            @method('PATCH')
            <label for="response" class="block text-sm font-semibold text-[#285B43]">Your message</label>
            <textarea id="response" name="response" rows="5" required maxlength="2000"
                class="w-full rounded-lg border border-[#DDE1D9] bg-[#FAFAF7] p-4">{{ old('response', $inquiry->response) }}</textarea>
            <button class="bg-[#285B43] px-6 py-3 font-semibold text-white hover:bg-[#1D4633]">Send reply</button>
        </form>
    </div>

    {{-- Existing Reply --}}
    <div class="mt-5 rounded-xl border border-[#E8E6DC] bg-white p-6">
        <h2 class="font-serif text-xl text-[#252923]">
            Your Response
        </h2>

        @if($inquiry->response ?? $inquiry->owner_response ?? null)
            <div class="mt-4 rounded-lg border border-[#DCE8DC] bg-[#F1F5EF] p-5">
                <p class="whitespace-pre-line text-sm leading-7 text-[#285B43]">{{ $inquiry->response ?? $inquiry->owner_response }}</p>
            </div>
        @else
            <p class="mt-3 text-sm text-[#77796F]">
                You have not responded to this inquiry yet.
            </p>
        @endif
    </div>

</div>
@endsection
