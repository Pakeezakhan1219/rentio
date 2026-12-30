@extends('layouts.landlord')

@section('title', 'Add Property | Rentio')

@section('content')
<section class="min-h-screen bg-[#F7F6F0] px-6 py-10">
    <div class="mx-auto max-w-4xl">

        <a href="{{ route('landlord.properties.index') }}"
           class="text-sm font-semibold text-[#285B43] hover:underline">
            ← Back to My Properties
        </a>

        <div class="mb-8 mt-6">
            <p class="text-sm font-semibold uppercase tracking-widest text-[#285B43]">
                New listing
            </p>
            <h1 class="mt-2 font-serif text-4xl text-[#252923]">
                List Your Property
            </h1>
            <p class="mt-2 text-gray-500">
                Provide accurate details to help tenants find your property.
            </p>
        </div>

        <x-flash-message />

        <div class="rounded-xl border border-[#E8E6DC] bg-white p-6 md:p-8">
            <form action="{{ route('landlord.properties.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                @include('landlord.properties._form')

            </form>
        </div>

    </div>
</section>
@endsection