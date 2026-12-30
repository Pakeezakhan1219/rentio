 @extends('layouts.market')

@section('title', 'Access Denied | Rentio')

@section('content')
<section class="min-h-screen bg-[#F7F6F0] flex items-center justify-center px-6 py-16">
    <div class="max-w-xl text-center">
        <p class="font-serif text-8xl font-bold text-[#285B43]">403</p>

        <h1 class="mt-5 font-serif text-3xl text-[#252923]">
            This place isn't yours to enter.
        </h1>

        <p class="mt-4 leading-7 text-gray-500">
            You don't have permission to access this page. Please check your account or return to a page you can access.
        </p>

        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ route('home') }}"
               class="rounded-lg bg-[#285B43] px-7 py-3 font-semibold text-white hover:bg-[#1D4532]">
                Back to Home
            </a>

            <a href="{{ url()->previous() }}"
               class="rounded-lg border border-[#285B43] px-7 py-3 font-semibold text-[#285B43] hover:bg-white">
                Go Back
            </a>
        </div>
    </div>
</section>
@endsection