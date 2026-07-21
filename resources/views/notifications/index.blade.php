<x-app-layout>

    <div class="max-w-7xl mx-auto py-8 px-4">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-8">

            <div>

                <h1 class="text-3xl font-bold text-gray-800">

                    🔔 Notifications

                </h1>

                <p class="text-gray-500 mt-1">

                    View all your latest alerts and updates.

                </p>

            </div>

            <span
                class="bg-green-100 text-green-700 px-4 py-2 rounded-full font-semibold">

                {{ $notifications->total() }} Notifications

            </span>

        </div>

        {{-- Success Message --}}
        @if(session('success'))

            <div class="mb-6 rounded-xl bg-green-100 border border-green-300 text-green-700 px-5 py-4">

                {{ session('success') }}

            </div>

        @endif

        {{-- Notifications --}}
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            @forelse($notifications as $notification)

                <div
                    class="border-b last:border-b-0 p-6 hover:bg-gray-50 transition">

                    <div class="flex justify-between items-start">

                        <div class="flex-1">

                            <div class="flex items-center gap-3">

                                @if($notification->is_read)

                                    <span
                                        class="w-3 h-3 rounded-full bg-gray-400"></span>

                                @else

                                    <span
                                        class="w-3 h-3 rounded-full bg-green-500 animate-pulse"></span>

                                @endif

                                <h2
                                    class="text-lg font-semibold text-gray-800">

                                    {{ $notification->title }}

                                </h2>

                            </div>

                            <p class="text-gray-600 mt-3">

                                {{ $notification->message }}

                            </p>

                            <div class="mt-4 text-sm text-gray-400">

                                {{ $notification->created_at->diffForHumans() }}

                            </div>

                        </div>

                        @if(!$notification->is_read)

                            <form
                                action="{{ route('notifications.read', $notification) }}"
                                method="POST">

                                @csrf

                                @method('PATCH')

                                <button
                                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">

                                    Mark as Read

                                </button>

                            </form>

                        @endif

                    </div>

                </div>

            @empty

                <div class="py-20 text-center">

                    <div class="text-7xl mb-6">

                        🔔

                    </div>

                    <h2 class="text-2xl font-bold text-gray-700">

                        No Notifications

                    </h2>

                    <p class="text-gray-500 mt-3">

                        You're all caught up.

                    </p>

                </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        @if($notifications->hasPages())

            <div class="mt-8">

                {{ $notifications->links() }}

            </div>

        @endif

    </div>

</x-app-layout>