@auth
<a href="{{ route('notifications.index') }}" class="text-sm font-semibold text-[#285B43]">
    Notifications
    @if ($unread = auth()->user()->unreadNotifications()->count())
        <span class="ml-1 rounded-full bg-[#285B43] px-2 py-1 text-xs text-white">{{ $unread }}</span>
    @endif
</a>
@endauth
