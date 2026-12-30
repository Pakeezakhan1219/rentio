 @extends('layouts.market')

@section('title', 'Something Went Wrong | Rentio')

@section('content')
<section class="min-h-screen bg-[#F7F6F0] flex items-center justify-center px-6 py-16">
    <div class="max-w-xl text-center">
        <p class="font-serif text-8xl font-bold text-[#285B43]">500</p>

        <h1 class="mt-5 font-serif text-3xl text-[#252923]">
            We're having a little trouble.
        </h1>

        <p class="mt-4 leading-7 text-gray-500">
            Something went wrong on our end. Please try again in a moment.
        </p>

        <a href="{{ route('home') }}"
           class="mt-8 inline-block rounded-lg bg-[#285B43] px-7 py-3 font-semibold text-white hover:bg-[#1D4532]">
            Return to Rentio
        </a>
    </div>
</section>
@endsection