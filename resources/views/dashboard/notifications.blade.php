<div class="bg-white rounded-2xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-6">

        <h2 class="text-xl font-bold">
            🔔 Recent Notifications
        </h2>

        <a href="{{ route('notifications.index') }}"
           class="text-green-600 font-semibold hover:underline">
            View All
        </a>

    </div>

    @php
        $notifications = \App\Models\Notification::latest()->take(5)->get();
    @endphp

    @forelse($notifications as $notification)

        <div class="flex items-start gap-4 py-4 border-b">

            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-xl">
                🔔
            </div>

            <div class="flex-1">

                <h3 class="font-semibold">
                    {{ $notification->title ?? 'Notification' }}
                </h3>

                <p class="text-gray-600 text-sm mt-1">
                    {{ $notification->message ?? 'No message available.' }}
                </p>

                <p class="text-xs text-gray-400 mt-2">
                    {{ $notification->created_at?->diffForHumans() }}
                </p>

            </div>

        </div>

    @empty

        <div class="text-center py-10">

            <div class="text-6xl mb-3">
                🔔
            </div>

            <p class="text-gray-500">
                No notifications available.
            </p>

        </div>

    @endforelse

</div>