@php
    use Illuminate\Support\Str;
    $unreadCount = Auth::user()->unread_notifications_count;
    $latestNotifications = Auth::user()->notifications()->latest()->take(5)->get();
@endphp

<div class="relative" x-data="{ open: false }">
    <button type="button" 
            class="relative focus:outline-none" 
            @click="open = !open; console.log('Alpine dropdown toggled:', open)">
        <i data-lucide="bell" class="h-6 w-6 text-gray-600"></i>
        @if($unreadCount > 0)
            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-medium rounded-full px-1">
                {{ $unreadCount }}
            </span>
        @endif
    </button>

    <div x-show="open" 
         x-cloak
         @click.outside="open = false"
         class="origin-top-right absolute right-0 mt-2 w-72 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
        <div class="py-2 max-h-96 overflow-y-auto">
            @forelse($latestNotifications as $notification)
                <a href="{{ $notification->url ?? '#' }}"
                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 {{ !$notification->read ? 'font-semibold' : '' }}">
                    <div class="flex justify-between items-center">
                        <span>{{ $notification->title }}</span>
                        @if(!$notification->read)
                            <span class="ml-2 inline-block w-2 h-2 bg-primary-600 rounded-full"></span>
                        @endif
                    </div>
                    <p class="text-xs text-gray-500 mt-1">{{ Str::limit($notification->message, 60) }}</p>
                </a>
            @empty
                <p class="px-4 py-2 text-sm text-gray-500">Tidak ada notifikasi.</p>
            @endforelse
        </div>
        <div class="border-t px-4 py-2 bg-gray-50">
            <a href="{{ route('admin.notifications.index') }}" class="block text-sm text-primary-600 hover:underline text-center">Lihat Semua Notifikasi</a>
        </div>
    </div>
</div>

