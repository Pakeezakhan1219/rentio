
@props([
    'path' => null,
    'alt' => 'Rental property',
    'class' => '',
])

@php
    $src = $path
        ? asset('storage/' . ltrim($path, '/'))
        : asset('images/property-placeholder.jpg');
@endphp

<img
    src="{{ $src }}"
    alt="{{ $alt }}"
    loading="lazy"
    class="object-cover {{ $class }}"
    onerror="this.onerror=null;this.src='{{ asset('images/property-placeholder.jpg') }}';"
>
