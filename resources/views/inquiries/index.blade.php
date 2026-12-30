@extends('layouts.market')

@section('title', 'My Inquiries | Rentio')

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
                    My Inquiries
                </h1>

                <p class="text-gray-500 mt-2">
                    View your conversations and responses from property owners.
                </p>
            </div>

            <a href="{{ route('properties.index') }}"
               class="inline-flex items-center justify-center bg-[#0F8A5F] text-white px-6 py-3 rounded-lg hover:bg-[#096B49] transition">
                Explore Properties →
            </a>
        </div>

        {{-- Inquiries --}}
        @forelse($inquiries as $inquiry)

            <div class="bg-white border border-[#E8E6DC] rounded-xl p-6 mb-5">

                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">

                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">
                            Inquiry #{{ $inquiry->id }}
                        </p>

                        <h2 class="text-xl font-semibold text-[#252923]">
                            {{ $inquiry->property->title }}
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $inquiry->property->area }},
                            {{ $inquiry->property->city }}
                        </p>
                    </div>

                    <p class="text-sm text-gray-400">
                        {{ $inquiry->created_at->format('d M Y, h:i A') }}
                    </p>

                </div>

                {{-- Inquiry Message --}}
                <div class="mt-6 bg-[#F7F6F0] rounded-lg p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">
                        Your Message
                    </p>

                    <p class="text-gray-700 leading-relaxed">
                        {{ $inquiry->message }}
                    </p>
                </div>

                {{-- Landlord Response --}}
                <div class="mt-5 border-l-4 border-[#0F8A5F] pl-4">

                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">
                        Landlord's Response
                    </p>

                    @if($inquiry->response)
                        <p class="text-gray-700 leading-relaxed">
                            {{ $inquiry->response }}
                        </p>
                    @else
                        <p class="text-sm text-gray-400 italic">
                            Waiting for the property owner to respond.
                        </p>
                    @endif

                </div>

                {{-- Property Link --}}
                <div class="flex justify-end mt-6 pt-5 border-t border-gray-100">
                    <a href="{{ route('properties.show', $inquiry->property->slug) }}"
                       class="text-sm font-semibold text-[#0F8A5F] hover:text-[#096B49]">
                        View Property →
                    </a>
                </div>

            </div>

        @empty

            <div class="bg-white border border-[#E8E6DC] rounded-xl py-20 px-6 text-center">

                <div class="text-5xl mb-5">✉</div>

                <h2 class="text-xl font-semibold text-[#252923]">
                    No inquiries yet
                </h2>

                <p class="text-gray-500 mt-2 mb-7">
                    You haven't contacted any property owners yet.
                </p>

                <a href="{{ route('properties.index') }}"
                   class="inline-block bg-[#0F8A5F] text-white px-7 py-3 rounded-lg hover:bg-[#096B49] transition">
                    Browse Properties
                </a>

            </div>

        @endforelse

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $inquiries->links() }}
        </div>

    </div>
</div>

@endsection