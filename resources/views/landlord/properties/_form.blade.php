@php
    $editing = isset($property);
    $selectedAmenities = old(
        'amenities',
        $editing ? $property->amenities->pluck('id')->toArray() : []
    );
@endphp

<div class="space-y-8">

    {{-- Basic Information --}}
    <div>
        <h2 class="mb-5 border-b border-gray-100 pb-3 font-serif text-2xl text-[#285B43]">
            Basic Information
        </h2>

        <div class="grid gap-5 md:grid-cols-2">

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-gray-700">Property Title *</label>
                <input type="text" name="title"
                       value="{{ old('title', $property->title ?? '') }}"
                       required
                       placeholder="e.g. Spacious Family House in Model Town"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#285B43] focus:ring-[#285B43]">
                @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-gray-700">Description *</label>
                <textarea name="description" rows="5" required
                          placeholder="Describe your property, its features and surroundings..."
                          class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#285B43] focus:ring-[#285B43]">{{ old('description', $property->description ?? '') }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">Property Type *</label>
                <select name="property_type" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3">
                    <option value="">Select type</option>
                    @foreach(['house', 'apartment', 'portion', 'room', 'hostel', 'commercial'] as $type)
                        <option value="{{ $type }}"
                            @selected(old('property_type', $property->property_type ?? '') === $type)>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
                @error('property_type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">Rental Type *</label>
                <select name="rental_type" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3">
                    <option value="">Select rental period</option>
                    @foreach(['daily', 'weekly', 'monthly'] as $type)
                        <option value="{{ $type }}"
                            @selected(old('rental_type', $property->rental_type ?? 'monthly') === $type)>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
                @error('rental_type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

        </div>
    </div>

    {{-- Location --}}
    <div>
        <h2 class="mb-5 border-b border-gray-100 pb-3 font-serif text-2xl text-[#285B43]">
            Property Location
        </h2>

        <div class="grid gap-5 md:grid-cols-2">

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">City *</label>
                <input type="text" name="city" required
                       value="{{ old('city', $property->city ?? '') }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
                @error('city') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">Area / Locality *</label>
                <input type="text" name="area" required
                       value="{{ old('area', $property->area ?? '') }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
                @error('area') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-gray-700">Full Address</label>
                <input type="text" name="address"
                       value="{{ old('address', $property->address ?? '') }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
                @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

        </div>
    </div>

    {{-- Property Details --}}
    <div>
        <h2 class="mb-5 border-b border-gray-100 pb-3 font-serif text-2xl text-[#285B43]">
            Property Details
        </h2>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">Bedrooms</label>
                <input type="number" name="bedrooms" min="0"
                       value="{{ old('bedrooms', $property->bedrooms ?? 0) }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
                @error('bedrooms') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">Bathrooms</label>
                <input type="number" name="bathrooms" min="0"
                       value="{{ old('bathrooms', $property->bathrooms ?? 0) }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
                @error('bathrooms') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">Area Size</label>
                <input type="number" name="area_size" min="0" step="0.01"
                       value="{{ old('area_size', $property->area_size ?? '') }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
                @error('area_size') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">Area Unit</label>
                <select name="area_unit" class="w-full rounded-lg border border-gray-300 px-4 py-3">
                    @foreach(['marla', 'kanal', 'sqft'] as $unit)
                        <option value="{{ $unit }}"
                            @selected(old('area_unit', $property->area_unit ?? 'marla') === $unit)>
                            {{ strtoupper($unit) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">Furnishing</label>
                <select name="furnished" class="w-full rounded-lg border border-gray-300 px-4 py-3">
                    <option value="0" @selected((string) old('furnished', $property->furnished ?? 0) === '0')>Unfurnished</option>
                    <option value="1" @selected((string) old('furnished', $property->furnished ?? 0) === '1')>Furnished</option>
                </select>
            </div>

        </div>
    </div>

    {{-- Pricing --}}
    <div>
        <h2 class="mb-5 border-b border-gray-100 pb-3 font-serif text-2xl text-[#285B43]">
            Rental Pricing
        </h2>

        <div class="grid gap-5 md:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">Rent (PKR) *</label>
                <input type="number" name="price" min="1" step="0.01" required
                       value="{{ old('price', $property->price ?? '') }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
                @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">Security Deposit (PKR)</label>
                <input type="number" name="security_deposit" min="0" step="0.01"
                       value="{{ old('security_deposit', $property->security_deposit ?? 0) }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
                @error('security_deposit') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">Advance Rent (PKR)</label>
                <input type="number" name="advance_rent" min="0" step="0.01"
                       value="{{ old('advance_rent', $property->advance_rent ?? 0) }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3">
                @error('advance_rent') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

        </div>
    </div>

    {{-- Amenities --}}
    <div>
        <h2 class="mb-5 border-b border-gray-100 pb-3 font-serif text-2xl text-[#285B43]">
            Amenities
        </h2>

        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
            @foreach($amenities as $amenity)
                <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200 p-3 hover:border-[#285B43]">
                    <input type="checkbox"
                           name="amenities[]"
                           value="{{ $amenity->id }}"
                           @checked(in_array($amenity->id, $selectedAmenities))
                           class="rounded border-gray-300 text-[#285B43] focus:ring-[#285B43]">
                    <span class="text-sm text-gray-700">{{ $amenity->name }}</span>
                </label>
            @endforeach
        </div>

        @error('amenities') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Images --}}
    <div>
        <h2 class="mb-5 border-b border-gray-100 pb-3 font-serif text-2xl text-[#285B43]">
            Property Images
        </h2>

        @if($editing && $property->images->isNotEmpty())
            <div class="mb-5 grid grid-cols-2 gap-4 sm:grid-cols-3">
                @foreach($property->images as $image)
                    <div class="overflow-hidden rounded-lg border border-gray-200">
                        <img src="{{ asset('storage/' . $image->image_path) }}"
                             alt="Property image"
                             class="h-36 w-full object-cover">
                    </div>
                @endforeach
            </div>
            <p class="mb-4 text-sm text-gray-500">
                Existing images are shown above. Upload additional images below.
            </p>
        @endif

        <input type="file" name="images[]" multiple accept="image/*"
               class="w-full rounded-lg border border-gray-300 bg-white p-3">
        <p class="mt-2 text-xs text-gray-500">
            You can select multiple property images.
        </p>
        @error('images') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        @error('images.*') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Submit --}}
    <div class="flex flex-wrap justify-end gap-3 border-t border-gray-100 pt-6">
        <a href="{{ route('landlord.properties.index') }}"
           class="rounded-lg border border-gray-300 px-6 py-3 font-semibold text-gray-600 hover:bg-gray-50">
            Cancel
        </a>

        <button type="submit"
                class="rounded-lg bg-[#285B43] px-8 py-3 font-semibold text-white hover:bg-[#1D4532]">
            {{ $editing ? 'Save Changes' : 'Submit Property' }}
        </button>
    </div>

</div>