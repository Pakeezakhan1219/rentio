
@extends('layouts.admin')

@section('title', 'Manage Users | Rentio')
@section('page_heading', 'User Management')

@section('content')

<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-xs font-bold uppercase tracking-widest text-[#8A927F]">Platform Accounts</p>
        <h1 class="mt-2 text-3xl font-extrabold text-[#202820]">Manage Users</h1>
        <p class="mt-2 text-sm text-[#777D75]">View and manage all registered Rentio accounts.</p>
    </div>

    <div class="border border-[#E6E3DB] bg-white px-5 py-3">
        <p class="text-xs text-[#777D75]">Total registered users</p>
        <p class="mt-1 text-2xl font-bold text-[#315C45]">{{ $users->total() }}</p>
    </div>
</div>

{{-- Search --}}
<form method="GET" action="{{ route('admin.users.index') }}"
      class="mb-6 flex flex-col gap-3 sm:flex-row">
    <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Search by name or email..."
        class="w-full border border-[#E6E3DB] bg-white px-4 py-3 text-sm focus:border-[#315C45] focus:outline-none"
    >

    <select name="role"
            class="border border-[#E6E3DB] bg-white px-4 py-3 text-sm focus:border-[#315C45] focus:outline-none">
        <option value="">All roles</option>
        <option value="tenant" @selected(request('role') === 'tenant')>Tenants</option>
        <option value="landlord" @selected(request('role') === 'landlord')>Landlords</option>
        <option value="admin" @selected(request('role') === 'admin')>Admins</option>
    </select>

    <button class="bg-[#315C45] px-6 py-3 text-sm font-semibold text-white hover:bg-[#244735]">
        Filter
    </button>

    @if(request()->hasAny(['search', 'role']))
        <a href="{{ route('admin.users.index') }}"
           class="border border-[#E6E3DB] bg-white px-5 py-3 text-center text-sm font-semibold text-[#315C45]">
            Reset
        </a>
    @endif
</form>

<div class="overflow-hidden border border-[#E6E3DB] bg-white">

    <div class="border-b border-[#E6E3DB] px-6 py-5">
        <h2 class="font-bold text-[#202820]">Registered Accounts</h2>
        <p class="mt-1 text-xs text-[#777D75]">Account information and registration dates</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F7F5F0] text-xs uppercase tracking-wider text-[#777D75]">
                <tr>
                    <th class="px-6 py-4">User</th>
                    <th class="px-6 py-4">Role</th>
                    <th class="px-6 py-4">Joined</th>
                    <th class="px-6 py-4">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-[#F0EEE8]">
                @forelse($users as $user)
                    <tr class="hover:bg-[#FAF9F6]">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#E7EEE8] font-bold text-[#315C45]">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <div>
                                    <p class="font-semibold text-[#202820]">{{ $user->name }}</p>
                                    <p class="mt-1 text-xs text-[#777D75]">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            @php
                                $roleStyles = [
                                    'admin' => 'bg-purple-50 text-purple-700',
                                    'landlord' => 'bg-green-50 text-green-700',
                                    'tenant' => 'bg-blue-50 text-blue-700',
                                ];
                            @endphp

                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $roleStyles[$user->role] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-[#777D75]">
                            {{ $user->created_at->format('d M Y') }}
                        </td>

                        <td class="px-6 py-4">
                            <a href="{{ route('admin.users.show', $user) }}"
                               class="font-semibold text-[#315C45] hover:underline">
                                View Details →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-14 text-center text-[#777D75]">
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-t border-[#E6E3DB] px-6 py-5">
        {{ $users->withQueryString()->links() }}
    </div>
</div>

@endsection
