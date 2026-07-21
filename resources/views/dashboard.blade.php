<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-green-700">
                    🌾 AgriSecure AI Dashboard
                </h2>

                <p class="text-gray-500 mt-1">
                    Welcome back, {{ Auth::user()->name }}
                </p>
            </div>

            <div class="text-right">
                <p class="text-sm text-gray-500">
                    {{ now()->format('l, d M Y') }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- AI Welcome Card -->

            <div class="bg-gradient-to-r from-green-600 to-emerald-500 rounded-3xl shadow-xl p-8 text-white">

                <h1 class="text-4xl font-bold">
                    👋 Hello {{ Auth::user()->name }}
                </h1>

                <p class="mt-3 text-lg opacity-90">
                    Welcome to your AI-powered farming dashboard.
                </p>

                <div class="mt-6 bg-white/20 rounded-2xl p-5">

                    <h3 class="text-xl font-bold">
                        🤖 AI Insight
                    </h3>

                    <p class="mt-2">
                        Your farm is ready for intelligent monitoring.
                        Add your first farm to begin AI analysis.
                    </p>

                </div>

            </div>

            <!-- Statistics -->

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mt-8">

                <div class="bg-white rounded-3xl shadow-lg p-6">

                    <h3 class="text-gray-500">
                        Total Farms
                    </h3>

                    <h1 class="text-4xl font-bold mt-3 text-green-600">
                        0
                    </h1>

                </div>

                <div class="bg-white rounded-3xl shadow-lg p-6">

                    <h3 class="text-gray-500">
                        Active Crops
                    </h3>

                    <h1 class="text-4xl font-bold mt-3 text-emerald-600">
                        0
                    </h1>

                </div>

                <div class="bg-white rounded-3xl shadow-lg p-6">

                    <h3 class="text-gray-500">
                        AI Health Score
                    </h3>

                    <h1 class="text-4xl font-bold mt-3 text-blue-600">
                        100%
                    </h1>

                </div>

                <div class="bg-white rounded-3xl shadow-lg p-6">

                    <h3 class="text-gray-500">
                        Notifications
                    </h3>

                    <h1 class="text-4xl font-bold mt-3 text-red-500">
                        0
                    </h1>

                </div>

            </div>

            <!-- Bottom Section -->

            <div class="grid md:grid-cols-2 gap-6 mt-8">

                <div class="bg-white rounded-3xl shadow-lg p-6">

                    <h2 class="text-2xl font-bold mb-4">

                        🌤 Weather

                    </h2>

                    <p class="text-gray-600">

                        Live weather information will appear here.

                    </p>

                </div>

                <div class="bg-white rounded-3xl shadow-lg p-6">

                    <h2 class="text-2xl font-bold mb-4">

                        🤖 AI Recommendations

                    </h2>

                    <p class="text-gray-600">

                        AI recommendations will be displayed after adding farms and crops.

                    </p>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>