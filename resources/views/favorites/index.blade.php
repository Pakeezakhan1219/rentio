@extends('layouts.market')
@section('title', 'Saved rentals | Rentio')
@section('content')
<section class="mx-auto max-w-7xl px-6 py-12">
<h1 class="mb-7 font-serif text-4xl text-[#285B43]">Saved rentals</h1>
<x-flash-message />
<div class="grid gap-6 md:grid-cols-3">
@forelse ($favorites as $favorite)
    @if ($favorite->property->status === 'approved')
        <div>
            <x-property-card :property="$favorite->property" />
            <form method="POST" action="{{ route('favorites.toggle', $favorite->property) }}" class="mt-3">
                @csrf
                <button class="text-sm font-semibold text-[#285B43]">Remove from saved rentals</button>
            </form>
        </div>
    @else
        <p class="border bg-white p-6">This saved rental is currently unavailable.</p>
    @endif
@empty
    <p>No saved rentals yet. Save a property from its listing page.</p>
@endforelse
</div>
<div class="mt-8">{{ $favorites->links() }}</div>
</section>
@endsection
