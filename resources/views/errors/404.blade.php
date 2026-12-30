 @extends('layouts.market')

@section('title', 'Page Not Found | Rentio')

@section('content')
<section class="min-h-screen bg-[#F7F6F0] flex items-center justify-center px-6 py-16">
    <div class="max-w-xl text-center">
        <p class="font-serif text-8xl font-bold text-[#285B43]">404</p>

        <h1 class="mt-5 font-serif text-3xl text-[#252923]">
            Looks like this place is gone.
        </h1>

        <p class="mt-4 leading-7 text-gray-500">
            The page you're looking for doesn't exist or may have been moved. Let's help you find somewhere else.
        </p>

        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ route('home') }}"
               class="rounded-lg bg-[#285B43] px-7 py-3 font-semibold text-white hover:bg-[#1D4532]">
                Back to Home
            </a>

            <a href="{{ route('properties.index') }}"
               class="rounded-lg border border-[#285B43] px-7 py-3 font-semibold text-[#285B43] hover:bg-white">
                Explore Rentals
            </a>
        </div>
    </div>
</section>
@endsection