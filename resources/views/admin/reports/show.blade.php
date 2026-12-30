
@extends('layouts.admin')

@section('title', 'Report Details | Rentio')
@section('page_heading', 'Report Review')

@section('content')

<a href="{{ route('admin.reports.index') }}"
   class="text-sm font-semibold text-[#315C45] hover:underline">
    ← Back to Reports
</a>

<div class="mt-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-xs font-bold uppercase tracking-widest text-[#8A927F]">
            Report #{{ $report->id }}
        </p>

        <h1 class="mt-2 text-3xl font-extrabold text-[#202820]">
            Report Details
        </h1>

        <p class="mt-2 text-sm text-[#777D75]">
            Submitted {{ $report->created_at->format('d M Y, h:i A') }}
        </p>
    </div>

    @php
        $statusStyles = [
            'pending' => 'bg-amber-50 text-amber-700',
            'reviewed' => 'bg-blue-50 text-blue-700',
            'resolved' => 'bg-green-50 text-green-700',
            'dismissed' => 'bg-gray-100 text-gray-600',
        ];
    @endphp

    <span class="rounded-full px-4 py-2 text-sm font-semibold {{ $statusStyles[$report->status] ?? 'bg-gray-100 text-gray-600' }}">
        {{ ucfirst($report->status) }}
    </span>
</div>

{{-- Reporter Information --}}
<div class="mt-8 border border-[#E6E3DB] bg-white p-6">
    <h2 class="font-bold text-[#202820]">Reporter Information</h2>

    @if($report->user)
        <div class="mt-5 flex items-center gap-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#E7EEE8] text-lg font-bold text-[#315C45]">
                {{ strtoupper(substr($report->user->name, 0, 1)) }}
            </div>

            <div>
                <p class="font-semibold text-[#202820]">
                    {{ $report->user->name }}
                </p>
                <p class="mt-1 text-sm text-[#777D75]">
                    {{ $report->user->email }}
                </p>
                <p class="mt-1 text-xs text-[#999B92]">
                    {{ ucfirst($report->user->role) }}
                </p>
            </div>

            <a href="{{ route('admin.users.show', $report->user) }}"
               class="ml-auto text-sm font-semibold text-[#315C45] hover:underline">
                View Account →
            </a>
        </div>
    @else
        <p class="mt-4 text-sm text-[#777D75]">
            The reporting account is no longer available.
        </p>
    @endif
</div>

{{-- Reported Property --}}
@if($report->property)
    <div class="mt-5 border border-[#E6E3DB] bg-white p-6">
        <h2 class="font-bold text-[#202820]">Reported Property</h2>

        <div class="mt-5 flex flex-col gap-5 sm:flex-row">

            <div class="h-40 overflow-hidden rounded-lg bg-[#F0EEE8] sm:w-48">
                @if($report->property->images->first())
                    <img
                        src="{{ asset('storage/' . $report->property->images->first()->image_path) }}"
                        alt="{{ $report->property->title }}"
                        class="h-full w-full object-cover"
                    >
                @else
                    <div class="flex h-full items-center justify-center text-sm text-[#999B92]">
                        No image
                    </div>
                @endif
            </div>

            <div class="flex-1">
                <h3 class="font-semibold text-[#202820]">
                    {{ $report->property->title }}
                </h3>

                <p class="mt-2 text-sm text-[#777D75]">
                    {{ $report->property->area }}, {{ $report->property->city }}
                </p>

                <p class="mt-2 font-semibold text-[#315C45]">
                    Rs. {{ number_format($report->property->price) }}
                </p>

                <a href="{{ route('admin.properties.show', $report->property) }}"
                   class="mt-4 inline-block text-sm font-semibold text-[#315C45] hover:underline">
                    Review Property →
                </a>
            </div>
        </div>
    </div>
@endif

{{-- Reported User --}}
@if($report->reportedUser)
    <div class="mt-5 border border-[#E6E3DB] bg-white p-6">
        <h2 class="font-bold text-[#202820]">Reported User</h2>

        <div class="mt-4 flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#E7EEE8] font-bold text-[#315C45]">
                {{ strtoupper(substr($report->reportedUser->name, 0, 1)) }}
            </div>

            <div>
                <p class="font-semibold text-[#202820]">
                    {{ $report->reportedUser->name }}
                </p>
                <p class="text-sm text-[#777D75]">
                    {{ $report->reportedUser->email }}
                </p>
            </div>

            <a href="{{ route('admin.users.show', $report->reportedUser) }}"
               class="ml-auto text-sm font-semibold text-[#315C45] hover:underline">
                View Account →
            </a>
        </div>
    </div>
@endif

{{-- Complaint --}}
<div class="mt-5 border border-[#E6E3DB] bg-white p-6">
    <h2 class="font-bold text-[#202820]">Complaint Details</h2>

    <div class="mt-5">
        <p class="text-xs uppercase tracking-wider text-[#999B92]">Reason</p>
        <p class="mt-2 font-semibold text-[#202820]">
            {{ $report->reason }}
        </p>
    </div>

    @if($report->description)
        <div class="mt-5 border-t border-[#E6E3DB] pt-5">
            <p class="text-xs uppercase tracking-wider text-[#999B92]">
                Additional Description
            </p>

            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-[#555D54]">
                {{ $report->description }}
            </p>
        </div>
    @endif
</div>

{{-- Admin Action --}}
<div class="mt-5 border border-[#E6E3DB] bg-white p-6">
    <h2 class="font-bold text-[#202820]">Update Report Status</h2>

    <p class="mt-2 text-sm text-[#777D75]">
        Record the outcome of your investigation.
    </p>

    <form method="POST"
          action="{{ route('admin.reports.update', $report) }}"
          class="mt-5 space-y-4">

        @csrf
        @method('PATCH')

        <div>
            <label for="status" class="mb-2 block text-sm font-semibold text-[#202820]">
                Report Status
            </label>

            <select name="status" id="status" required
                    class="w-full border border-[#E6E3DB] bg-white px-4 py-3 text-sm focus:border-[#315C45] focus:outline-none">
                @foreach(['pending', 'reviewed', 'resolved', 'dismissed'] as $status)
                    <option value="{{ $status }}" @selected($report->status === $status)>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>

            @error('status')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="bg-[#315C45] px-7 py-3 text-sm font-semibold text-white hover:bg-[#244735]">
            Save Report Decision
        </button>
    </form>
</div>

@endsection
