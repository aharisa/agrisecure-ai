<div class="bg-white rounded-2xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-6">

        <h2 class="text-xl font-bold">
            ⚡ Quick Actions
        </h2>

        <span class="text-sm text-gray-500">
            Frequently Used
        </span>

    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">

        <a href="{{ route('farms.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white rounded-2xl p-6 text-center transition">

            <div class="text-4xl mb-3">🌾</div>

            <h3 class="font-bold">
                Add Farm
            </h3>

        </a>

        <a href="{{ route('crops.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white rounded-2xl p-6 text-center transition">

            <div class="text-4xl mb-3">🌱</div>

            <h3 class="font-bold">
                Add Crop
            </h3>

        </a>

        <a href="{{ route('weather.index') }}"
           class="bg-yellow-500 hover:bg-yellow-600 text-white rounded-2xl p-6 text-center transition">

            <div class="text-4xl mb-3">🌦️</div>

            <h3 class="font-bold">
                Weather
            </h3>

        </a>

        <a href="{{ route('ai.index') }}"
           class="bg-purple-600 hover:bg-purple-700 text-white rounded-2xl p-6 text-center transition">

            <div class="text-4xl mb-3">🤖</div>

            <h3 class="font-bold">
                AI Assistant
            </h3>

        </a>

    </div>

</div>