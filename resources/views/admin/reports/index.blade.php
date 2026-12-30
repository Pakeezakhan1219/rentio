
@extends('layouts.admin')

@section('title', 'Manage Reports | Rentio')
@section('page_heading', 'Report Management')

@section('content')

<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-xs font-bold uppercase tracking-widest text-[#8A927F]">
            Platform Safety
        </p>
        <h1 class="mt-2 text-3xl font-extrabold text-[#202820]">
            User Reports
        </h1>
        <p class="mt-2 text-sm text-[#777D75]">
            Review complaints and reports submitted on Rentio.
        </p>
    </div>

    <div class="border border-[#E6E3DB] bg-white px-5 py-3">
        <p class="text-xs text-[#777D75]">Total reports</p>
        <p class="mt-1 text-2xl font-bold text-[#315C45]">
            {{ $reports->total() }}
        </p>
    </div>
</div>

{{-- Filters --}}
<form method="GET" action="{{ route('admin.reports.index') }}"
      class="mb-6 flex flex-col gap-3 sm:flex-row">

    <select name="status"
            class="border border-[#E6E3DB] bg-white px-4 py-3 text-sm focus:border-[#315C45] focus:outline-none">
        <option value="">All statuses</option>
        @foreach(['pending', 'reviewed', 'resolved', 'dismissed'] as $status)
            <option value="{{ $status }}" @selected(request('status') === $status)>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>

    <select name="type"
            class="border border-[#E6E3DB] bg-white px-4 py-3 text-sm focus:border-[#315C45] focus:outline-none">
        <option value="">All report types</option>
        <option value="property" @selected(request('type') === 'property')>
            Property Reports
        </option>
        <option value="user" @selected(request('type') === 'user')>
            User Reports
        </option>
    </select>

    <button type="submit"
            class="bg-[#315C45] px-6 py-3 text-sm font-semibold text-white hover:bg-[#244735]">
        Filter Reports
    </button>

    @if(request()->hasAny(['status', 'type']))
        <a href="{{ route('admin.reports.index') }}"
           class="border border-[#E6E3DB] bg-white px-5 py-3 text-center text-sm font-semibold text-[#315C45]">
            Reset
        </a>
    @endif
</form>

{{-- Reports Table --}}
<div class="overflow-hidden border border-[#E6E3DB] bg-white">

    <div class="border-b border-[#E6E3DB] px-6 py-5">
        <h2 class="font-bold text-[#202820]">Submitted Reports</h2>
        <p class="mt-1 text-xs text-[#777D75]">
            Complaints requiring administrative attention
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">

            <thead class="bg-[#F7F5F0] text-xs uppercase tracking-wider text-[#777D75]">
                <tr>
                    <th class="px-6 py-4">Report</th>
                    <th class="px-6 py-4">Submitted By</th>
                    <th class="px-6 py-4">Reported Item</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-[#F0EEE8]">

                @forelse($reports as $report)
                    <tr class="hover:bg-[#FAF9F6]">

                        <td class="px-6 py-4">
                            <p class="font-semibold text-[#202820]">
                                Report #{{ $report->id }}
                            </p>
                            <p class="mt-1 max-w-[180px] truncate text-xs text-[#777D75]">
                                {{ $report->reason }}
                            </p>
                        </td>

                        <td class="px-6 py-4">
                            <p class="font-medium text-[#202820]">
                                {{ $report->user->name ?? 'Unknown user' }}
                            </p>
                            <p class="mt-1 text-xs text-[#777D75]">
                                {{ $report->user->email ?? 'Unavailable' }}
                            </p>
                        </td>

                        <td class="px-6 py-4">
                            @if($report->property)
                                <span class="rounded-full bg-[#EEF3EC] px-3 py-1 text-xs font-semibold text-[#315C45]">
                                    Property
                                </span>
                                <p class="mt-2 max-w-[180px] truncate font-medium text-[#202820]">
                                    {{ $report->property->title }}
                                </p>
                            @elseif($report->reportedUser)
                                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                    User
                                </span>
                                <p class="mt-2 font-medium text-[#202820]">
                                    {{ $report->reportedUser->name }}
                                </p>
                            @else
                                <span class="text-xs text-[#777D75]">Item unavailable</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @php
                                $statusStyles = [
                                    'pending' => 'bg-amber-50 text-amber-700',
                                    'reviewed' => 'bg-blue-50 text-blue-700',
                                    'resolved' => 'bg-green-50 text-green-700',
                                    'dismissed' => 'bg-gray-100 text-gray-600',
                                ];
                            @endphp

                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$report->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($report->status) }}
                            </span>
                        </td>

                        <td class="whitespace-nowrap px-6 py-4 text-[#777D75]">
                            {{ $report->created_at->format('d M Y') }}
                        </td>

                        <td class="px-6 py-4">
                            <a href="{{ route('admin.reports.show', $report) }}"
                               class="font-semibold text-[#315C45] hover:underline">
                                Review →
                            </a>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-14 text-center text-[#777D75]">
                            <p class="font-semibold text-[#202820]">No reports found.</p>
                            <p class="mt-2 text-xs">Reports will appear here when users submit complaints.</p>
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <div class="border-t border-[#E6E3DB] px-6 py-5">
        {{ $reports->withQueryString()->links() }}
    </div>

</div>

@endsection
