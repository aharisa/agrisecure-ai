<div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">

    <div class="flex items-center justify-between p-6 border-b">

        <div>

            <h2 class="text-xl font-bold">
                🌦 Weather Overview
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Current weather around your farm
            </p>

        </div>

        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">

            LIVE

        </span>

    </div>

    <div class="p-6">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            {{-- Left --}}

            <div class="flex flex-col items-center justify-center rounded-2xl bg-gradient-to-br from-blue-50 to-green-50 p-6">

                <div class="text-7xl animate-pulse">

                    ☀️

                </div>

                <h3 class="text-5xl font-bold mt-4">

                    29°C

                </h3>

                <p class="text-gray-500 mt-2">

                    Sunny

                </p>

            </div>

            {{-- Right --}}

            <div class="space-y-4">

                <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4">

                    <span>💧 Humidity</span>

                    <strong>71%</strong>

                </div>

                <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4">

                    <span>💨 Wind</span>

                    <strong>12 km/h</strong>

                </div>

                <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4">

                    <span>🌧 Rain Chance</span>

                    <strong class="text-green-600">

                        40%

                    </strong>

                </div>

                <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4">

                    <span>☀️ UV Index</span>

                    <strong>

                        Moderate

                    </strong>

                </div>

            </div>

        </div>

        <div class="mt-6 rounded-2xl bg-green-50 border border-green-200 p-5">

            <h3 class="font-bold text-green-700 mb-3">

                🌱 AI Irrigation Recommendation

            </h3>

            <p class="text-gray-600 leading-7">

                Current weather conditions are suitable for irrigation during the
                early morning or evening. This helps reduce water evaporation
                and improves water absorption by crops.

            </p>

        </div>

        <div class="mt-6 flex items-center justify-between flex-wrap gap-3">

            <div class="flex items-center gap-2 text-gray-600">

                📍

                <span>

                    {{ auth()->user()->state ?? 'Abuja' }},
                    {{ auth()->user()->country ?? 'Nigeria' }}

                </span>

            </div>

            <div class="text-green-600 font-semibold">

                Updated Just Now

            </div>

        </div>

    </div>

</div>