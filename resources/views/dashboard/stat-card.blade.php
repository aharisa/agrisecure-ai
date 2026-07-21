<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">

    {{-- Total Users --}}
    <div class="bg-white rounded-3xl shadow hover:shadow-xl transition duration-300 p-5 border border-gray-100">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-xs text-gray-500 uppercase tracking-wide">
                    Users
                </p>

                <h2 class="text-2xl md:text-3xl font-bold mt-2">
                    {{ $totalUsers }}
                </h2>

            </div>

            <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl">
                👨‍🌾
            </div>

        </div>

    </div>

    {{-- Farms --}}
    <div class="bg-white rounded-3xl shadow hover:shadow-xl transition duration-300 p-5 border border-gray-100">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-xs text-gray-500 uppercase tracking-wide">
                    Farms
                </p>

                <h2 class="text-2xl md:text-3xl font-bold mt-2">
                    {{ $totalFarms }}
                </h2>

            </div>

            <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center text-3xl">
                🌾
            </div>

        </div>

    </div>

    {{-- Active Farms --}}
    <div class="bg-white rounded-3xl shadow hover:shadow-xl transition duration-300 p-5 border border-gray-100">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-xs text-gray-500 uppercase tracking-wide">
                    Active
                </p>

                <h2 class="text-2xl md:text-3xl font-bold text-green-600 mt-2">
                    {{ $activeFarms }}
                </h2>

            </div>

            <div class="w-14 h-14 rounded-2xl bg-emerald-100 flex items-center justify-center text-3xl">
                ✅
            </div>

        </div>

    </div>

    {{-- Crops --}}
    <div class="bg-white rounded-3xl shadow hover:shadow-xl transition duration-300 p-5 border border-gray-100">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-xs text-gray-500 uppercase tracking-wide">
                    Crops
                </p>

                <h2 class="text-2xl md:text-3xl font-bold mt-2">
                    {{ $totalCrops }}
                </h2>

            </div>

            <div class="w-14 h-14 rounded-2xl bg-lime-100 flex items-center justify-center text-3xl">
                🌱
            </div>

        </div>

    </div>

    {{-- Crop Scans --}}
    <div class="bg-white rounded-3xl shadow hover:shadow-xl transition duration-300 p-5 border border-gray-100">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-xs text-gray-500 uppercase tracking-wide">
                    Scans
                </p>

                <h2 class="text-2xl md:text-3xl font-bold mt-2">
                    {{ $totalScans }}
                </h2>

            </div>

            <div class="w-14 h-14 rounded-2xl bg-purple-100 flex items-center justify-center text-3xl">
                📷
            </div>

        </div>

    </div>

    {{-- AI Chats --}}
    <div class="bg-white rounded-3xl shadow hover:shadow-xl transition duration-300 p-5 border border-gray-100">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-xs text-gray-500 uppercase tracking-wide">
                    AI Chats
                </p>

                <h2 class="text-2xl md:text-3xl font-bold mt-2">
                    {{ $totalAIChats }}
                </h2>

            </div>

            <div class="w-14 h-14 rounded-2xl bg-indigo-100 flex items-center justify-center text-3xl">
                🤖
            </div>

        </div>

    </div>

    {{-- Weather --}}
    <div class="bg-white rounded-3xl shadow hover:shadow-xl transition duration-300 p-5 border border-gray-100">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-xs text-gray-500 uppercase tracking-wide">
                    Weather
                </p>

                <h2 class="text-2xl md:text-3xl font-bold mt-2">
                    {{ $totalWeatherLogs }}
                </h2>

            </div>

            <div class="w-14 h-14 rounded-2xl bg-cyan-100 flex items-center justify-center text-3xl">
                🌦️
            </div>

        </div>

    </div>

    {{-- Farm Health --}}
    <div class="rounded-3xl bg-gradient-to-r from-green-600 to-emerald-500 text-white shadow-lg p-5 hover:shadow-2xl transition duration-300">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-xs uppercase tracking-wide text-green-100">
                    Farm Health
                </p>

                <h2 class="text-3xl font-bold mt-2">
                    92%
                </h2>

                <p class="text-sm mt-1 text-green-100">
                    Excellent
                </p>

            </div>

            <div class="text-5xl">
                💚
            </div>

        </div>

    </div>

</div>