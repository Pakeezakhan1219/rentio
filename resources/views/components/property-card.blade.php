@props(['property'])

@php
    $image = $property->images->firstWhere('is_primary', true) ?? $property->images->first();

    $imageUrl = $image ? asset('storage/' . $image->image_path) : asset('images/property-placeholder.jpg');

    $details = [];

    if ($property->bedrooms) {
        $details[] = trans_choice(':count Bed|:count Beds', $property->bedrooms);
    }

    if ($property->bathrooms) {
        $details[] = trans_choice(':count Bath|:count Baths', $property->bathrooms);
    }

    if ($property->area_size) {
        $details[] = $property->area_size . ' ' . $property->area_unit;
    }
@endphp

<article class="group bg-white border border-[#e8e5dc] overflow-hidden hover:border-[#9eae9e] transition duration-300">

    {{-- Property Image --}}
    <a href="{{ route('properties.show', $property->slug) }}" class="block relative overflow-hidden bg-[#eeeee7]">

        <img src="{{ $imageUrl }}" alt="{{ $property->title }}" loading="lazy"
            class="w-full h-60 object-cover group-hover:scale-[1.03] transition duration-500">

        {{-- Property Status --}}
        @if ($property->is_verified)
            <span class="absolute top-4 left-4 bg-[#e8f1e8] text-[#28583d] px-3 py-1 text-xs font-bold">
                Verified
            </span>
        @endif

        @if ($property->rental_type)
            <span class="absolute top-4 right-4 bg-white/95 text-[#343b34] px-3 py-1 text-xs font-semibold capitalize">
                {{ $property->rental_type }}
            </span>
        @endif
    </a>

    {{-- Property Information --}}
    <div class="p-5">

        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-xs uppercase tracking-wider text-[#8a8d82] font-semibold">
                    {{ ucfirst($property->property_type) }}
                </p>

                <h3 class="text-lg font-bold text-[#252b26] mt-1 leading-snug group-hover:text-[#1c6b50] transition">
                    <a href="{{ route('properties.show', $property->slug) }}">
                        {{ $property->title }}
                    </a>
                </h3>
            </div>
        </div>

        <p class="text-sm text-[#777c72] mt-2">
            <span class="mr-1">⌖</span>
            {{ $property->area ? $property->area . ', ' : '' }}{{ $property->city }}
        </p>

        {{-- Property Details --}}
        @if (count($details))
            <div class="flex flex-wrap gap-x-4 gap-y-2 mt-4 text-xs text-[#686e64]">
                @foreach ($details as $detail)
                    <span>{{ $detail }}</span>
                @endforeach

                @if ($property->furnished)
                    <span>Furnished</span>
                @endif
            </div>
        @endif

        <div class="border-t border-[#eeece5] mt-5 pt-4 flex items-end justify-between">

            <div>
                <p class="text-xs text-[#898d82]">Starting from</p>

                <p class="text-xl font-extrabold text-[#1c6b50] mt-1">
                    Rs. {{ number_format((float) $property->price) }}
                    <span class="text-xs font-medium text-[#777c72]">
                        
                      {{ match ($property->rental_type) {
                            'daily' => 'day',
                            'weekly' => 'week',
                            'monthly' => 'month',
                            default => $property->rental_type,
                        } }} 
                    </span>

                </p>
            </div>

            <a href="{{ route('properties.show', $property->slug) }}"
                class="text-sm font-bold text-[#1c6b50] hover:text-[#154d3b]">
                View Details →
            </a>

        </div>

    </div>
</article>
