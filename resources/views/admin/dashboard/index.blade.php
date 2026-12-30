
@extends('layouts.admin')

@section('title', 'Admin Dashboard | Rentio')
@section('page_heading', 'Platform Overview')

@section('content')

{{-- Welcome --}}
<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-sm font-semibold uppercase tracking-widest text-[#8A927F]">
            Administration
        </p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#202820]">
            Dashboard Overview
        </h1>
        <p class="mt-2 text-sm text-[#777D75]">
            Monitor Rentio's activity and manage your rental marketplace.
        </p>
    </div>

    <div class="text-sm text-[#777D75]">
        {{ now()->format('l, d F Y') }}
    </div>
</div>


{{-- Statistics --}}
<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

    <div class="rounded-xl border border-[#E6E3DB] bg-white p-6">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-[#777D75]">Total Users</p>
            <span class="text-xl text-[#315C45]">♙</span>
        </div>
        <p class="mt-4 text-3xl font-extrabold text-[#202820]">
            {{ number_format($stats['users']) }}
        </p>
        <p class="mt-2 text-xs text-[#8A927F]">Registered accounts</p>
    </div>

    <div class="rounded-xl border border-[#E6E3DB] bg-white p-6">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-[#777D75]">Total Properties</p>
            <span class="text-xl text-[#315C45]">⌂</span>
        </div>
        <p class="mt-4 text-3xl font-extrabold text-[#202820]">
            {{ number_format($stats['properties']) }}
        </p>
        <p class="mt-2 text-xs text-[#8A927F]">Listed on Rentio</p>
    </div>

    <div class="rounded-xl border border-[#E6E3DB] bg-white p-6">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-[#777D75]">Pending Approvals</p>
            <span class="text-xl text-amber-600">◷</span>
        </div>
        <p class="mt-4 text-3xl font-extrabold text-amber-700">
            {{ number_format($stats['pending_properties']) }}
        </p>
        <p class="mt-2 text-xs text-[#8A927F]">Properties awaiting review</p>
    </div>

    <div class="rounded-xl border border-[#E6E3DB] bg-white p-6">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-[#777D75]">Booking Requests</p>
            <span class="text-xl text-[#315C45]">▤</span>
        </div>
        <p class="mt-4 text-3xl font-extrabold text-[#202820]">
            {{ number_format($stats['bookings']) }}
        </p>
        <p class="mt-2 text-xs text-[#8A927F]">Total booking requests</p>
    </div>

</div>


{{-- Secondary statistics --}}
<div class="mt-5 grid gap-5 sm:grid-cols-3">

    <div class="flex items-center justify-between rounded-xl border border-[#E6E3DB] bg-white p-5">
        <div>
            <p class="text-sm text-[#777D75]">Tenants</p>
            <p class="mt-2 text-2xl font-bold text-[#202820]">
                {{ number_format($stats['tenants']) }}
            </p>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#EEF3EC] text-xl text-[#315C45]">
            ♙
        </div>
    </div>

    <div class="flex items-center justify-between rounded-xl border border-[#E6E3DB] bg-white p-5">
        <div>
            <p class="text-sm text-[#777D75]">Landlords</p>
            <p class="mt-2 text-2xl font-bold text-[#202820]">
                {{ number_format($stats['landlords']) }}
            </p>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#EEF3EC] text-xl text-[#315C45]">
            ⌂
        </div>
    </div>

    <div class="flex items-center justify-between rounded-xl border border-[#E6E3DB] bg-white p-5">
        <div>
            <p class="text-sm text-[#777D75]">Reports Received</p>
            <p class="mt-2 text-2xl font-bold text-[#202820]">
                {{ number_format($stats['reports']) }}
            </p>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#F8F0E7] text-xl text-amber-700">
            ⚑
        </div>
    </div>

</div>


{{-- Quick Actions --}}
<div class="mt-9">
    <div class="mb-4">
        <h2 class="text-lg font-bold text-[#202820]">Quick Management</h2>
        <p class="mt-1 text-sm text-[#777D75]">
            Access the main administration sections.
        </p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <a href="{{ route('admin.properties.index') }}"
           class="group border border-[#E6E3DB] bg-white p-5 transition hover:border-[#315C45]">
            <span class="text-2xl text-[#315C45]">⌂</span>
            <h3 class="mt-4 font-bold text-[#202820]">Manage Properties</h3>
            <p class="mt-1 text-sm text-[#777D75]">
                Review and approve property listings.
            </p>
            <p class="mt-4 text-sm font-semibold text-[#315C45] group-hover:underline">
                Open properties →
            </p>
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="group border border-[#E6E3DB] bg-white p-5 transition hover:border-[#315C45]">
            <span class="text-2xl text-[#315C45]">♙</span>
            <h3 class="mt-4 font-bold text-[#202820]">Manage Users</h3>
            <p class="mt-1 text-sm text-[#777D75]">
                View and manage tenant and landlord accounts.
            </p>
            <p class="mt-4 text-sm font-semibold text-[#315C45] group-hover:underline">
                Open users →
            </p>
        </a>

        <a href="{{ route('admin.reports.index') }}"
           class="group border border-[#E6E3DB] bg-white p-5 transition hover:border-[#315C45]">
            <span class="text-2xl text-[#315C45]">⚑</span>
            <h3 class="mt-4 font-bold text-[#202820]">Review Reports</h3>
            <p class="mt-1 text-sm text-[#777D75]">
                Investigate reports submitted by users.
            </p>
            <p class="mt-4 text-sm font-semibold text-[#315C45] group-hover:underline">
                Open reports →
            </p>
        </a>

        <a href="{{ route('home') }}"
           target="_blank"
           class="group border border-[#E6E3DB] bg-white p-5 transition hover:border-[#315C45]">
            <span class="text-2xl text-[#315C45]">↗</span>
            <h3 class="mt-4 font-bold text-[#202820]">Visit Marketplace</h3>
            <p class="mt-1 text-sm text-[#777D75]">
                See Rentio from a visitor's perspective.
            </p>
            <p class="mt-4 text-sm font-semibold text-[#315C45] group-hover:underline">
                Open website →
            </p>
        </a>

    </div>
</div>


{{-- Recent Properties and Users --}}
<div class="mt-10 grid gap-6 xl:grid-cols-2">

    {{-- Recent Properties --}}
    <div class="overflow-hidden border border-[#E6E3DB] bg-white">
        <div class="flex items-center justify-between border-b border-[#E6E3DB] px-6 py-5">
            <div>
                <h2 class="font-bold text-[#202820]">Recent Properties</h2>
                <p class="mt-1 text-xs text-[#777D75]">Latest submitted listings</p>
            </div>

            <a href="{{ route('admin.properties.index') }}"
               class="text-sm font-semibold text-[#315C45] hover:underline">
                View all →
            </a>
        </div>

        @forelse($recentProperties as $property)
            <div class="flex items-center gap-4 border-b border-[#F0EEE8] px-6 py-4 last:border-0">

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

                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-[#202820]">
                        {{ $property->title }}
                    </p>
                    <p class="mt-1 text-xs text-[#777D75]">
                        {{ $property->city }} · {{ $property->user->name ?? 'Unknown landlord' }}
                    </p>
                    <p class="mt-1 text-xs font-medium text-[#315C45]">
                        Rs. {{ number_format($property->price) }} / {{ $property->rental_type }}
                    </p>
                </div>

                @php
                    $propertyStatusStyles = [
                        'pending' => 'bg-amber-50 text-amber-700',
                        'approved' => 'bg-green-50 text-green-700',
                        'rejected' => 'bg-red-50 text-red-700',
                        'rented' => 'bg-blue-50 text-blue-700',
                        'inactive' => 'bg-gray-100 text-gray-600',
                    ];
                @endphp

                <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $propertyStatusStyles[$property->status] ?? 'bg-gray-100 text-gray-600' }}">
                    {{ ucfirst($property->status) }}
                </span>

            </div>
        @empty
            <div class="px-6 py-12 text-center text-sm text-[#777D75]">
                No properties have been submitted yet.
            </div>
        @endforelse
    </div>


    {{-- Recent Users --}}
    <div class="overflow-hidden border border-[#E6E3DB] bg-white">
        <div class="flex items-center justify-between border-b border-[#E6E3DB] px-6 py-5">
            <div>
                <h2 class="font-bold text-[#202820]">Recently Registered</h2>
                <p class="mt-1 text-xs text-[#777D75]">Latest platform accounts</p>
            </div>

            <a href="{{ route('admin.users.index') }}"
               class="text-sm font-semibold text-[#315C45] hover:underline">
                View all →
            </a>
        </div>

        @forelse($recentUsers as $user)
            <div class="flex items-center gap-4 border-b border-[#F0EEE8] px-6 py-4 last:border-0">

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#E7EEE8] font-bold text-[#315C45]">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-[#202820]">
                        {{ $user->name }}
                    </p>
                    <p class="truncate text-xs text-[#777D75]">
                        {{ $user->email }}
                    </p>
                </div>

                <div class="text-right">
                    <span class="rounded-full bg-[#EEF3EC] px-3 py-1 text-xs font-semibold text-[#315C45]">
                        {{ ucfirst($user->role) }}
                    </span>
                    <p class="mt-2 text-xs text-[#999B92]">
                        {{ $user->created_at->format('d M Y') }}
                    </p>
                </div>

            </div>
        @empty
            <div class="px-6 py-12 text-center text-sm text-[#777D75]">
                No users registered yet.
            </div>
        @endforelse
    </div>

</div>

@endsection
