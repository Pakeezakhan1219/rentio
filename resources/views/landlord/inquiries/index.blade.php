
@extends('layouts.landlord')

@section('title', 'Property Inquiries | Rentio')

@section('content')
<div class="mx-auto max-w-7xl px-6 py-10">

    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm font-medium uppercase tracking-widest text-[#8A927F]">
                Communication
            </p>
            <h1 class="mt-2 font-serif text-4xl text-[#285B43]">
                Property Inquiries
            </h1>
            <p class="mt-2 text-sm text-[#77796F]">
                Messages from people interested in your rental properties.
            </p>
        </div>

        <a href="{{ route('landlord.dashboard') }}"
           class="rounded-lg border border-[#DADDD3] px-5 py-3 text-sm font-semibold text-[#285B43] transition hover:bg-[#F0F2EB]">
            Back to Dashboard
        </a>
    </div>

    <x-flash-message />

    @if($inquiries->count())
        <div class="overflow-hidden rounded-xl border border-[#E8E6DC] bg-white">

            <div class="border-b border-[#E8E6DC] px-6 py-5">
                <h2 class="font-serif text-xl text-[#252923]">
                    Received Messages
                </h2>
                <p class="mt-1 text-sm text-[#77796F]">
                    {{ $inquiries->total() }} total inquiries
                </p>
            </div>

            <div class="divide-y divide-[#EEEDE7]">
                @foreach($inquiries as $inquiry)
                    <div class="flex flex-col gap-4 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-3">
                                <h3 class="font-semibold text-[#252923]">
                                    {{ $inquiry->user->name ?? 'Unknown user' }}
                                </h3>

                                <span class="rounded-full bg-[#EEF3EC] px-3 py-1 text-xs font-medium text-[#285B43]">
                                    Inquiry #{{ $inquiry->id }}
                                </span>
                            </div>

                            <p class="mt-1 text-sm text-[#77796F]">
                                {{ $inquiry->user->email ?? 'No email available' }}
                            </p>

                            <p class="mt-2 text-sm font-medium text-[#285B43]">
                                {{ $inquiry->property->title ?? 'Property unavailable' }}
                            </p>

                            <p class="mt-2 text-sm leading-6 text-[#66685F]">
                                {{ \Illuminate\Support\Str::limit($inquiry->message, 120) }}
                            </p>

                            <p class="mt-2 text-xs text-[#999B92]">
                                Received {{ $inquiry->created_at->format('d M Y, h:i A') }}
                            </p>
                        </div>

                        <div class="shrink-0">
                            <a href="{{ route('landlord.inquiries.show', $inquiry) }}"
                               class="inline-flex items-center rounded-lg bg-[#285B43] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1F4935]">
                                View Inquiry
                                <span class="ml-2">→</span>
                            </a>
                        </div>

                    </div>
                @endforeach
            </div>

            <div class="border-t border-[#E8E6DC] px-6 py-5">
                {{ $inquiries->links() }}
            </div>
        </div>
    @else
        <div class="rounded-xl border border-dashed border-[#DADDD3] bg-white px-6 py-16 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#EEF3EC] text-2xl text-[#285B43]">
                ✉
            </div>

            <h2 class="mt-5 font-serif text-2xl text-[#252923]">
                No inquiries yet
            </h2>

            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[#77796F]">
                When tenants contact you about your properties, their messages will appear here.
            </p>

            <a href="{{ route('landlord.properties.index') }}"
               class="mt-6 inline-block rounded-lg bg-[#285B43] px-6 py-3 text-sm font-semibold text-white hover:bg-[#1F4935]">
                Manage My Properties
            </a>
        </div>
    @endif

</div>
@endsection
