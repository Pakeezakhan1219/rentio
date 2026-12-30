
@extends('layouts.admin')

@section('title', 'Manage Properties | Rentio')
@section('page_heading', 'Property Management')

@section('content')

<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-xs font-bold uppercase tracking-widest text-[#8A927F]">Rental Listings</p>
        <h1 class="mt-2 text-3xl font-extrabold text-[#202820]">Manage Properties</h1>
        <p class="mt-2 text-sm text-[#777D75]">
            Review listings and manage property approvals.
        </p>
    </div>

    <div class="border border-[#E6E3DB] bg-white px-5 py-3">
        <p class="text-xs text-[#777D75]">Total listings</p>
        <p class="mt-1 text-2xl font-bold text-[#315C45]">{{ $properties->total() }}</p>
    </div>
</div>

{{-- Filters --}}
<form method="GET" action="{{ route('admin.properties.index') }}"
      class="mb-6 flex flex-col gap-3 sm:flex-row">

    <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Search property title, city or area..."
        class="w-full border border-[#E6E3DB] bg-white px-4 py-3 text-sm focus:border-[#315C45] focus:outline-none"
    >

    <select name="status"
            class="border border-[#E6E3DB] bg-white px-4 py-3 text-sm focus:border-[#315C45] focus:outline-none">
        <option value="">All statuses</option>
        @foreach(['pending', 'approved', 'rejected', 'rented', 'inactive'] as $status)
            <option value="{{ $status }}" @selected(request('status') === $status)>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>

    <button class="bg-[#315C45] px-6 py-3 text-sm font-semibold text-white hover:bg-[#244735]">
        Filter
    </button>

    @if(request()->hasAny(['search', 'status']))
        <a href="{{ route('admin.properties.index') }}"
           class="border border-[#E6E3DB] bg-white px-5 py-3 text-center text-sm font-semibold text-[#315C45]">
            Reset
        </a>
    @endif
</form>

<div class="overflow-hidden border border-[#E6E3DB] bg-white">

    <div class="border-b border-[#E6E3DB] px-6 py-5">
        <h2 class="font-bold text-[#202820]">Property Listings</h2>
        <p class="mt-1 text-xs text-[#777D75]">All properties submitted by landlords</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F7F5F0] text-xs uppercase tracking-wider text-[#777D75]">
                <tr>
                    <th class="px-6 py-4">Property</th>
                    <th class="px-6 py-4">Landlord</th>
                    <th class="px-6 py-4">Price</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-[#F0EEE8]">
                @forelse($properties as $property)
                    <tr class="hover:bg-[#FAF9F6]">

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-14 w-16 shrink-0 overflow-hidden rounded-lg bg-[#F0EEE8]">
                                    @if($property->images->first())
                                        <img
                                            src="{{ asset('storage/' . $property->images->first()->image_path) }}"
                                            alt="{{ $property->title }}"
                                            class="h-full w-full object-cover"
                                        >
                                    @else
                                        <div class="flex h-full items-center justify-center text-xs text-[#999B92]">
                                            No image
                                        </div>
                                    @endif
                                </div>

                                <div class="min-w-0">
                                    <p class="max-w-xs truncate font-semibold text-[#202820]">
                                        {{ $property->title }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#777D75]">
                                        {{ $property->area }}, {{ $property->city }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#999B92]">
                                        {{ ucfirst($property->property_type) }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4 text-[#555D54]">
                            {{ $property->user->name ?? 'Unknown' }}
                        </td>

                        <td class="px-6 py-4">
                            <p class="font-semibold text-[#202820]">
                                Rs. {{ number_format($property->price) }}
                            </p>
                            <p class="mt-1 text-xs text-[#777D75]">
                                / {{ $property->rental_type }}
                            </p>
                        </td>

                        <td class="px-6 py-4">
                            @php
                                $statusStyles = [
                                    'pending' => 'bg-amber-50 text-amber-700',
                                    'approved' => 'bg-green-50 text-green-700',
                                    'rejected' => 'bg-red-50 text-red-700',
                                    'rented' => 'bg-blue-50 text-blue-700',
                                    'inactive' => 'bg-gray-100 text-gray-600',
                                ];
                            @endphp

                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$property->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($property->status) }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <a href="{{ route('admin.properties.show', $property) }}"
                               class="font-semibold text-[#315C45] hover:underline">
                                Review →
                            </a>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-14 text-center text-[#777D75]">
                            No properties found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-t border-[#E6E3DB] px-6 py-5">
        {{ $properties->withQueryString()->links() }}
    </div>

</div>

@endsection
