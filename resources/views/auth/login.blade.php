
@extends('layouts.guest')

@section('title', 'Login | Rentio')

@section('content')

<div class="flex min-h-[85vh] items-center justify-center bg-[#F4F2EA] px-4 py-12">

    <div class="w-full max-w-md border border-[#E5E5DD] bg-white px-7 py-9 shadow-sm sm:px-10">

        <div class="mb-8 text-center">
            <a href="{{ route('home') }}"
               class="text-3xl font-bold tracking-tight text-[#285B43]">
                rentio<span class="text-[#A6B49F]">.</span>
            </a>

            <h1 class="mt-6 text-2xl font-semibold text-[#26352B]">
                Welcome back
            </h1>

            <p class="mt-2 text-sm text-[#858C85]">
                Log in to continue to your Rentio account.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session('status'))
            <div class="mb-5 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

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
                    autofocus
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
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    class="w-full border border-[#DDE1D9] bg-[#FAFAF7] px-4 py-3 text-sm outline-none transition focus:border-[#39765A] focus:ring-1 focus:ring-[#39765A]"
                >
            </div>

            <div class="flex items-center justify-between gap-3 text-sm">
                <label class="flex items-center gap-2 text-[#68716B]">
                    <input
                        type="checkbox"
                        name="remember"
                        class="border-[#C9D1C8] text-[#285B43] focus:ring-[#39765A]"
                    >
                    Remember me
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="font-medium text-[#39765A] hover:underline">
                        Forgot password?
                    </a>
                @endif
            </div>

            <button
                type="submit"
                class="w-full bg-[#285B43] py-3.5 text-sm font-semibold text-white transition hover:bg-[#1D4633]"
            >
                Log in
            </button>
        </form>

        <div class="mt-7 border-t border-[#ECEDE8] pt-6 text-center">
            <p class="text-sm text-[#777F78]">
                Don't have an account?
                <a href="{{ route('register') }}"
                   class="font-semibold text-[#39765A] hover:underline">
                    Create account
                </a>
            </p>
        </div>

        <div class="mt-5 text-center">
            <a href="{{ route('home') }}"
               class="text-xs text-[#929991] hover:text-[#285B43]">
                ← Back to Rentio
            </a>
        </div>

    </div>
</div>

@endsection
