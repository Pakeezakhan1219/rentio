
@extends('layouts.admin')

@section('title', 'Review Property | Rentio')
@section('page_heading', 'Property Review')

@section('content')

<a href="{{ route('admin.properties.index') }}"
   class="text-sm font-semibold text-[#315C45] hover:underline">
    ← Back to Properties
</a>

<div class="mt-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-xs font-bold uppercase tracking-widest text-[#8A927F]">Listing Review</p>
        <h1 class="mt-2 text-3xl font-extrabold text-[#202820]">
            {{ $property->title }}
        </h1>
        <p class="mt-2 text-sm text-[#777D75]">
            Submitted {{ $property->created_at->format('d M Y') }}
        </p>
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

    <span class="rounded-full px-4 py-2 text-sm font-semibold {{ $statusStyles[$property->status] ?? 'bg-gray-100 text-gray-600' }}">
        {{ ucfirst($property->status) }}
    </span>
</div>

{{-- Property Images --}}
<div class="mt-8 border border-[#E6E3DB] bg-white p-6">
    <h2 class="mb-5 font-bold text-[#202820]">Property Images</h2>

    @if($property->images->count())
        <div class="grid grid-cols-2 gap-4 md:grid-cols-3">
            @foreach($property->images as $image)
                <div class="relative h-48 overflow-hidden bg-[#F0EEE8]">
                    <img
                        src="{{ asset('storage/' . $image->image_path) }}"
                        alt="{{ $property->title }}"
                        class="h-full w-full object-cover"
                    >

                    @if($image->is_primary)
                        <span class="absolute left-3 top-3 bg-[#315C45] px-3 py-1 text-xs font-semibold text-white">
                            Main Image
                        </span>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <p class="text-sm text-[#777D75]">No images uploaded.</p>
    @endif
</div>

{{-- Property Details --}}
<div class="mt-6 grid gap-6 lg:grid-cols-3">

    <div class="border border-[#E6E3DB] bg-white p-6 lg:col-span-2">
        <h2 class="font-bold text-[#202820]">Property Details</h2>

        <div class="mt-6 grid gap-5 sm:grid-cols-2">

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Property Type</p>
                <p class="mt-2 font-semibold text-[#202820]">{{ ucfirst($property->property_type) }}</p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Rental Type</p>
                <p class="mt-2 font-semibold text-[#202820]">{{ ucfirst($property->rental_type) }}</p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">City</p>
                <p class="mt-2 font-semibold text-[#202820]">{{ $property->city }}</p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Area</p>
                <p class="mt-2 font-semibold text-[#202820]">{{ $property->area }}</p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Bedrooms</p>
                <p class="mt-2 font-semibold text-[#202820]">{{ $property->bedrooms }}</p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Bathrooms</p>
                <p class="mt-2 font-semibold text-[#202820]">{{ $property->bathrooms }}</p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Area Size</p>
                <p class="mt-2 font-semibold text-[#202820]">
                    {{ $property->area_size ? $property->area_size . ' ' . $property->area_unit : 'Not specified' }}
                </p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Furnished</p>
                <p class="mt-2 font-semibold text-[#202820]">
                    {{ $property->furnished ? 'Yes' : 'No' }}
                </p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Security Deposit</p>
                <p class="mt-2 font-semibold text-[#202820]">
                    {{ $property->security_deposit !== null ? 'Rs. ' . number_format($property->security_deposit) : 'Not specified' }}
                </p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Advance Rent</p>
                <p class="mt-2 font-semibold text-[#202820]">
                    {{ $property->advance_rent !== null ? 'Rs. ' . number_format($property->advance_rent) : 'Not specified' }}
                </p>
            </div>

        </div>

        <div class="mt-7 border-t border-[#E6E3DB] pt-6">
            <p class="text-xs uppercase tracking-wider text-[#999B92]">Description</p>
            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-[#555D54]">
                {{ $property->description }}
            </p>
        </div>

        @if($property->address)
            <div class="mt-6 border-t border-[#E6E3DB] pt-6">
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Full Address</p>
                <p class="mt-2 text-sm text-[#202820]">{{ $property->address }}</p>
            </div>
        @endif

        @if($property->amenities->count())
            <div class="mt-6 border-t border-[#E6E3DB] pt-6">
                <p class="text-xs uppercase tracking-wider text-[#999B92]">Amenities</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach($property->amenities as $amenity)
                        <span class="bg-[#EEF3EC] px-3 py-2 text-xs font-semibold text-[#315C45]">
                            {{ $amenity->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Price and Landlord --}}
    <div class="space-y-6">

        <div class="border border-[#E6E3DB] bg-white p-6">
            <p class="text-xs uppercase tracking-wider text-[#999B92]">Rental Price</p>
            <p class="mt-3 text-3xl font-extrabold text-[#315C45]">
                Rs. {{ number_format($property->price) }}
            </p>
            <p class="mt-1 text-sm text-[#777D75]">
                Per {{ rtrim($property->rental_type, 'y') }}
            </p>
        </div>

        <div class="border border-[#E6E3DB] bg-white p-6">
            <h2 class="font-bold text-[#202820]">Landlord Information</h2>

            @if($property->user)
                <div class="mt-5 flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#E7EEE8] font-bold text-[#315C45]">
                        {{ strtoupper(substr($property->user->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-semibold text-[#202820]">{{ $property->user->name }}</p>
                        <p class="break-all text-xs text-[#777D75]">{{ $property->user->email }}</p>
                    </div>
                </div>

                <a href="{{ route('admin.users.show', $property->user) }}"
                   class="mt-5 inline-block text-sm font-semibold text-[#315C45] hover:underline">
                    View Landlord Account →
                </a>
            @else
                <p class="mt-4 text-sm text-[#777D75]">Landlord account unavailable.</p>
            @endif
        </div>

    </div>
</div>

{{-- Admin Approval --}}
<div class="mt-6 border border-[#E6E3DB] bg-white p-6">
    <h2 class="text-lg font-bold text-[#202820]">Listing Decision</h2>
    <p class="mt-2 text-sm text-[#777D75]">
        Review the listing carefully before changing its status.
    </p>

    <form method="POST"
          action="{{ route('admin.properties.update', $property) }}"
          class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-end">
        @csrf
        @method('PATCH')

        <div class="flex-1">
            <label for="status" class="mb-2 block text-sm font-semibold text-[#202820]">
                Property Status
            </label>

            <select name="status" id="status" required
                    class="w-full border border-[#E6E3DB] bg-white px-4 py-3 text-sm focus:border-[#315C45] focus:outline-none">
                @foreach(['pending', 'approved', 'rejected', 'rented', 'inactive'] as $status)
                    <option value="{{ $status }}" @selected($property->status === $status)>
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
            Save Decision
        </button>
    </form>
</div>

@endsection
