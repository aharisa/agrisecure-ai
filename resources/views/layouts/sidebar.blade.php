<!-- Mobile Overlay -->
<div
    id="sidebarOverlay"
    class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden">
</div>

<aside
    id="sidebar"
    class="fixed lg:sticky
           top-0 left-0
           w-72
           h-screen
           bg-green-900
           text-white
           shadow-2xl
           z-50
           transform
           -translate-x-full
           lg:translate-x-0
           transition-transform
           duration-300
           flex
           flex-col">

    <!-- Logo -->
    <div class="p-8 border-b border-green-800 flex-shrink-0">

        <h1 class="text-3xl font-extrabold">

            🌾 AgriSecure AI

        </h1>

        <p class="text-green-200 text-sm mt-2">

            Smart Farming Platform

        </p>

    </div>

    <!-- Menu -->
    <nav class="flex-1 overflow-y-auto py-4">

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-4 px-8 py-4 hover:bg-green-800 transition">

            <span class="text-xl">🏠</span>
            <span>Dashboard</span>

        </a>

        <a href="{{ route('farms.index') }}"
           class="flex items-center gap-4 px-8 py-4 hover:bg-green-800 transition">

            <span class="text-xl">🌾</span>
            <span>Farms</span>

        </a>

        <a href="{{ route('crops.index') }}"
           class="flex items-center gap-4 px-8 py-4 hover:bg-green-800 transition">

            <span class="text-xl">🌱</span>
            <span>Crops</span>

        </a>

        <a href="{{ route('weather.index') }}"
           class="flex items-center gap-4 px-8 py-4 hover:bg-green-800 transition">

            <span class="text-xl">🌦</span>
            <span>Weather</span>

        </a>

        <a href="{{ route('scanner.index') }}"
           class="flex items-center gap-4 px-8 py-4 hover:bg-green-800 transition">

            <span class="text-xl">📷</span>
            <span>Scanner</span>

        </a>

        <a href="{{ route('ai.index') }}"
           class="flex items-center gap-4 px-8 py-4 hover:bg-green-800 transition">

            <span class="text-xl">🤖</span>
            <span>AI Assistant</span>

        </a>

        <a href="{{ route('notifications.index') }}"
           class="flex items-center gap-4 px-8 py-4 hover:bg-green-800 transition">

            <span class="text-xl">🔔</span>
            <span>Notifications</span>

        </a>

        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-4 px-8 py-4 hover:bg-green-800 transition">

            <span class="text-xl">⚙️</span>
            <span>Profile</span>

        </a>

    </nav>

    <!-- Logout -->
    <div class="border-t border-green-800 p-6 flex-shrink-0">

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button
                type="submit"
                class="w-full rounded-xl bg-red-600 hover:bg-red-700 py-3 font-semibold transition">

                🚪 Logout

            </button>

        </form>

    </div>

</aside>