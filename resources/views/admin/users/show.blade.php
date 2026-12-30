
@extends('layouts.admin')

@section('title', 'User Details | Rentio')
@section('page_heading', 'User Details')

@section('content')

<a href="{{ route('admin.users.index') }}"
   class="text-sm font-semibold text-[#315C45] hover:underline">
    ← Back to Users
</a>

<div class="mt-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-xs font-bold uppercase tracking-widest text-[#8A927F]">Account Information</p>
        <h1 class="mt-2 text-3xl font-extrabold text-[#202820]">User Profile</h1>
    </div>

    @php
        $roleStyles = [
            'admin' => 'bg-purple-50 text-purple-700',
            'landlord' => 'bg-green-50 text-green-700',
            'tenant' => 'bg-blue-50 text-blue-700',
        ];
    @endphp

    <span class="rounded-full px-4 py-2 text-sm font-semibold {{ $roleStyles[$user->role] ?? 'bg-gray-100 text-gray-600' }}">
        {{ ucfirst($user->role) }}
    </span>
</div>

<div class="mt-8 grid gap-6 lg:grid-cols-3">

    {{-- Profile --}}
    <div class="border border-[#E6E3DB] bg-white p-7 text-center">
        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-[#E7EEE8] text-3xl font-bold text-[#315C45]">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <h2 class="mt-5 text-xl font-bold text-[#202820]">{{ $user->name }}</h2>
        <p class="mt-1 break-all text-sm text-[#777D75]">{{ $user->email }}</p>

        <div class="mt-6 border-t border-[#E6E3DB] pt-5 text-left">
            <p class="text-xs uppercase tracking-wider text-[#999B92]">Member Since</p>
            <p class="mt-2 text-sm font-semibold text-[#202820]">
                {{ $user->created_at->format('d F Y') }}
            </p>
        </div>
    </div>

    {{-- Account information --}}
    <div class="border border-[#E6E3DB] bg-white p-7 lg:col-span-2">
        <h2 class="text-lg font-bold text-[#202820]">Account Information</h2>

        <div class="mt-6 grid gap-6 sm:grid-cols-2">
            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Full Name</p>
                <p class="mt-2 font-semibold text-[#202820]">{{ $user->name }}</p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Email Address</p>
                <p class="mt-2 break-all font-semibold text-[#202820]">{{ $user->email }}</p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Account Role</p>
                <p class="mt-2 font-semibold text-[#202820]">{{ ucfirst($user->role) }}</p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Last Updated</p>
                <p class="mt-2 font-semibold text-[#202820]">
                    {{ $user->updated_at->format('d M Y') }}
                </p>
            </div>
        </div>

        @if($user->role === 'landlord')
            <div class="mt-8 border-t border-[#E6E3DB] pt-6">
                <h3 class="font-bold text-[#202820]">Landlord Activity</h3>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="bg-[#F7F5F0] p-4">
                        <p class="text-sm text-[#777D75]">Listed Properties</p>
                        <p class="mt-2 text-2xl font-bold text-[#315C45]">
                            {{ $user->properties_count ?? $user->properties()->count() }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>

</div>

{{-- Danger Zone --}}
@if($user->id !== auth()->id() && $user->role !== 'admin')
    <div class="mt-6 border border-red-200 bg-white p-6">
        <h2 class="font-bold text-red-700">Danger Zone</h2>
        <p class="mt-2 text-sm text-[#777D75]">
            Permanently delete this user account. Make sure you have reviewed the account first.
        </p>

        <form method="POST"
              action="{{ route('admin.users.destroy', $user) }}"
              class="mt-5"
              onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
            @csrf
            @method('DELETE')

            <button type="submit"
                    class="bg-red-600 px-5 py-3 text-sm font-semibold text-white hover:bg-red-700">
                Delete User
            </button>
        </form>
    </div>
@endif

@endsection
