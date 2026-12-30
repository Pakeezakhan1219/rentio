@extends('layouts.landlord')

@section('title', 'My Properties | Rentio')

@section('content')
<section class="min-h-screen bg-[#F7F6F0] px-6 py-10">
    <div class="mx-auto max-w-7xl">

        <div class="mb-9 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-[#285B43]">
                    Property management
                </p>
                <h1 class="mt-2 font-serif text-4xl text-[#252923]">My Properties</h1>
                <p class="mt-2 text-gray-500">Manage your rental listings in one place.</p>
            </div>

            <a href="{{ route('landlord.properties.create') }}"
               class="rounded-lg bg-[#285B43] px-6 py-3 text-center font-semibold text-white hover:bg-[#1D4532]">
                + Add Property
            </a>
        </div>


        @php
            $statusStyles = [
                'pending' => 'bg-amber-50 text-amber-700',
                'approved' => 'bg-green-50 text-green-700',
                'rejected' => 'bg-red-50 text-red-700',
                'rented' => 'bg-blue-50 text-blue-700',
                'inactive' => 'bg-gray-100 text-gray-600',
            ];
        @endphp

        @forelse($properties as $property)
            <div class="mb-5 rounded-xl border border-[#E8E6DC] bg-white p-5">
                <div class="flex flex-col gap-5 md:flex-row">

                    <div class="h-48 w-full flex-shrink-0 overflow-hidden rounded-lg bg-[#EEEDE5] md:w-64">
                        @if($property->images->isNotEmpty())
                            <img src="{{ asset('storage/' . $property->images->first()->image_path) }}"
                                 alt="{{ $property->title }}"
                                 class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center text-sm text-gray-400">
                                No property image
                            </div>
                        @endif
                    </div>

                    <div class="flex-1">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row">
                            <div>
                                <h2 class="text-xl font-semibold text-[#252923]">
                                    {{ $property->title }}
                                </h2>
                                <p class="mt-1 text-sm text-gray-500">
                                    {{ $property->area }}, {{ $property->city }}
                                </p>
                            </div>

                            <span class="h-fit w-fit rounded-full px-4 py-2 text-xs font-semibold uppercase
                                {{ $statusStyles[$property->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $property->status }}
                            </span>
                        </div>

                        <p class="mt-5 text-lg font-semibold text-[#285B43]">
                            Rs. {{ number_format($property->price) }}
                            <span class="text-sm font-normal text-gray-400">
                                / {{ $property->rental_type }}
                            </span>
                        </p>

                        <div class="mt-5 flex flex-wrap gap-3 border-t border-gray-100 pt-4">
                            <a href="{{ route('landlord.properties.show', $property) }}"
                               class="text-sm font-semibold text-[#285B43] hover:underline">
                                View Details
                            </a>

                            <a href="{{ route('landlord.properties.edit', $property) }}"
                               class="text-sm font-semibold text-blue-700 hover:underline">
                                Edit
                            </a>

                            <form action="{{ route('landlord.properties.destroy', $property) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this property?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-sm font-semibold text-red-600 hover:underline">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="rounded-xl border border-[#E8E6DC] bg-white px-6 py-20 text-center">
                <h2 class="font-serif text-2xl text-[#285B43]">No properties listed yet</h2>
                <p class="mt-3 text-gray-500">
                    Start listing your rental property to reach potential tenants.
                </p>
                <a href="{{ route('landlord.properties.create') }}"
                   class="mt-7 inline-block rounded-lg bg-[#285B43] px-7 py-3 font-semibold text-white hover:bg-[#1D4532]">
                    Add Your First Property
                </a>
            </div>
        @endforelse

        <div class="mt-8">
            {{ $properties->links() }}
        </div>

    </div>
</section>
@endsection