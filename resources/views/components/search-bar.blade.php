
@props(['types' => [], 'cities' => []])

<form action="{{ route('properties.index') }}"
      method="GET"
      class="bg-white border border-[#e6e4db] p-5 md:p-6">

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">

        {{-- Keyword --}}
        <div class="lg:col-span-2">
            <label for="search" class="block text-xs font-bold text-[#555d53] mb-2">
                WHAT ARE YOU LOOKING FOR?
            </label>

            <input type="text"
                   id="search"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search by property or area"
                   class="w-full border border-[#deded5] bg-[#fafaf7] px-4 py-3 text-sm focus:ring-1 focus:ring-[#1c6b50] focus:border-[#1c6b50]">
        </div>

        {{-- City --}}
        <div>
            <label for="city" class="block text-xs font-bold text-[#555d53] mb-2">
                CITY
            </label>

            <select name="city"
                    id="city"
                    class="w-full border border-[#deded5] bg-[#fafaf7] px-3 py-3 text-sm focus:ring-1 focus:ring-[#1c6b50]">

                <option value="">All Cities</option>

                @foreach($cities as $city)
                    <option value="{{ $city }}"
                        @selected(request('city') === $city)>
                        {{ $city }}
                    </option>
                @endforeach

            </select>
        </div>

        {{-- Property Type --}}
        <div>
            <label for="property_type" class="block text-xs font-bold text-[#555d53] mb-2">
                PROPERTY TYPE
            </label>

            <select name="property_type"
                    id="property_type"
                    class="w-full border border-[#deded5] bg-[#fafaf7] px-3 py-3 text-sm focus:ring-1 focus:ring-[#1c6b50]">

                <option value="">All Types</option>

                @foreach($types as $type)
                    @php
                        $value = is_array($type) ? $type['value'] : $type;
                        $label = is_array($type) ? $type['label'] : ucfirst($type);
                    @endphp

                    <option value="{{ $value }}"
                        @selected(request('property_type') === $value)>
                        {{ $label }}
                    </option>
                @endforeach

            </select>
        </div>

        {{-- Rental Duration --}}
        <div>
            <label for="rental_type" class="block text-xs font-bold text-[#555d53] mb-2">
                RENTAL PERIOD
            </label>

            <select name="rental_type"
                    id="rental_type"
                    class="w-full border border-[#deded5] bg-[#fafaf7] px-3 py-3 text-sm focus:ring-1 focus:ring-[#1c6b50]">

                <option value="">Any Period</option>

                <option value="daily" @selected(request('rental_type') === 'daily')>
                    Daily
                </option>

                <option value="weekly" @selected(request('rental_type') === 'weekly')>
                    Weekly
                </option>

                <option value="monthly" @selected(request('rental_type') === 'monthly')>
                    Monthly
                </option>

            </select>
        </div>

    </div>

    {{-- Price Range --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">

        <div>
            <label for="min_price" class="block text-xs font-bold text-[#555d53] mb-2">
                MINIMUM PRICE (RS.)
            </label>

            <input type="number"
                   min="0"
                   name="min_price"
                   id="min_price"
                   value="{{ request('min_price') }}"
                   placeholder="Minimum price"
                   class="w-full border border-[#deded5] bg-[#fafaf7] px-4 py-3 text-sm focus:ring-1 focus:ring-[#1c6b50]">
        </div>

        <div>
            <label for="max_price" class="block text-xs font-bold text-[#555d53] mb-2">
                MAXIMUM PRICE (RS.)
            </label>

            <input type="number"
                   min="0"
                   name="max_price"
                   id="max_price"
                   value="{{ request('max_price') }}"
                   placeholder="Maximum price"
                   class="w-full border border-[#deded5] bg-[#fafaf7] px-4 py-3 text-sm focus:ring-1 focus:ring-[#1c6b50]">
        </div>

    </div>

    <div class="flex flex-wrap justify-end gap-3 mt-5">

        <a href="{{ route('properties.index') }}"
           class="px-5 py-3 text-sm font-semibold text-[#666d63] hover:text-[#1c6b50]">
            Clear Filters
        </a>

        <button type="submit"
                class="bg-[#1c6b50] text-white px-7 py-3 text-sm font-bold hover:bg-[#154d3b] transition">
            Search Properties
        </button>

    </div>

</form>
