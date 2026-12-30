@extends('layouts.market')
@section('title', 'Become a landlord | Rentio')
@section('content')
<section class="mx-auto max-w-xl px-6 py-16">
    <div class="border border-[#E5E5DD] bg-white p-8">
        <h1 class="font-serif text-4xl text-[#285B43]">List your property</h1>
        <p class="mt-4 leading-7 text-[#556056]">Upgrade your existing Rentio account to manage listings and booking requests. Your bookings, saved rentals, and account details stay with you.</p>
        <x-flash-message />
        <form method="POST" action="{{ route('landlord.upgrade.store') }}" class="mt-6 space-y-5">
            @csrf
            <label class="flex items-start gap-3 text-sm text-[#354238]">
                <input type="checkbox" name="confirm" value="1" required class="mt-1 text-[#285B43]">
                <span>I want to upgrade my account to landlord.</span>
            </label>
            <button class="bg-[#285B43] px-6 py-3 font-semibold text-white hover:bg-[#1D4633]">Become a landlord</button>
        </form>
    </div>
</section>
@endsection
