
@extends('layouts.guest')

@section('title', 'Create Account | Rentio')

@section('content')

<div class="flex min-h-[85vh] items-center justify-center bg-[#F4F2EA] px-4 py-12">

    <div class="w-full max-w-md border border-[#E5E5DD] bg-white px-7 py-9 shadow-sm sm:px-10">

        <div class="mb-8 text-center">
            <a href="{{ route('home') }}"
               class="text-3xl font-bold tracking-tight text-[#285B43]">
                rentio<span class="text-[#A6B49F]">.</span>
            </a>

            <h1 class="mt-6 text-2xl font-semibold text-[#26352B]">
                {{ $isLandlord ? 'Create your landlord account' : 'Create your tenant account' }}
            </h1>

            <p class="mt-2 text-sm text-[#858C85]">
                {{ $isLandlord ? 'List your property and manage rental requests.' : 'Join Rentio and find your next space.' }}
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route($isLandlord ? 'landlord.register.store' : 'register') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-[#354238]">
                    Full name
                </label>

                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Enter your full name"
                    class="w-full border border-[#DDE1D9] bg-[#FAFAF7] px-4 py-3 text-sm outline-none transition focus:border-[#39765A] focus:ring-1 focus:ring-[#39765A]"
                >
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-[#354238]">
                    Email address
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="username"
                    placeholder="Enter your email"
                    class="w-full border border-[#DDE1D9] bg-[#FAFAF7] px-4 py-3 text-sm outline-none transition focus:border-[#39765A] focus:ring-1 focus:ring-[#39765A]"
                >
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-[#354238]">
                    Password
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Create a password"
                    class="w-full border border-[#DDE1D9] bg-[#FAFAF7] px-4 py-3 text-sm outline-none transition focus:border-[#39765A] focus:ring-1 focus:ring-[#39765A]"
                >
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-medium text-[#354238]">
                    Confirm password
                </label>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Enter your password again"
                    class="w-full border border-[#DDE1D9] bg-[#FAFAF7] px-4 py-3 text-sm outline-none transition focus:border-[#39765A] focus:ring-1 focus:ring-[#39765A]"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-[#285B43] py-3.5 text-sm font-semibold text-white transition hover:bg-[#1D4633]"
            >
                Create account
            </button>
        </form>

        <div class="mt-7 border-t border-[#ECEDE8] pt-6 text-center">
            <p class="text-sm text-[#777F78]">
                Already have an account?
                <a href="{{ route('login') }}"
                   class="font-semibold text-[#39765A] hover:underline">
                    Log in
                </a>
            </p>
        </div>

        <p class="mt-5 text-center text-sm text-[#39765A]">
            <a class="hover:underline" href="{{ route($isLandlord ? 'register' : 'landlord.register') }}">
                {{ $isLandlord ? 'Looking for a rental? Register as a tenant' : 'Have a property? Register as a landlord' }}
            </a>
        </p>

        <div class="mt-5 text-center">
            <a href="{{ route('home') }}"
               class="text-xs text-[#929991] hover:text-[#285B43]">
                ← Back to Rentio
            </a>
        </div>

    </div>
</div>

@endsection
