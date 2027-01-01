@extends('layouts.market')
@section('title', 'Notifications | Rentio')
@section('content')
<section class="mx-auto max-w-3xl px-6 py-12">
    <h1 class="mb-7 font-serif text-4xl text-[#285B43]">Notifications</h1>
    <div class="space-y-4">
        @forelse ($notifications as $notification)
            <article class="space-y-3 border border-[#E5E5DD] bg-white p-6">
                <p class="{{ $notification->read_at ? 'text-[#777c72]' : 'font-semibold text-[#285B43]' }}">{{ $notification->data['message'] }}</p>
                <p class="text-xs text-[#777c72]">{{ $notification->created_at->format('d M Y, H:i') }} · {{ $notification->read_at ? 'Read' : 'Unread' }}</p>
                <a href="{{ $notification->data['url'] }}" class="inline-block text-sm font-semibold text-[#285B43] hover:underline">View details →</a>
                @if (!$notification->read_at)
                    <form action="{{ route('notifications.update', $notification->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="text-sm text-[#285B43] underline">Mark as read</button>
                    </form>
                @endif
            </article>
        @empty
            <p class="border border-[#E5E5DD] bg-white p-6 text-[#777c72]">You're all caught up. Booking and inquiry updates will appear here.</p>
        @endforelse
    </div>
    <div class="mt-7">{{ $notifications->links() }}</div>
</section>
@endsection
