<div class="bg-white rounded-2xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-6">

        <h2 class="text-xl font-bold">
            📈 Farm Analytics
        </h2>

        <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm">
            AI Analytics
        </span>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-green-50 rounded-xl p-5">

            <h3 class="font-semibold text-green-700">
                🌾 Farms
            </h3>

            <p class="text-4xl font-bold mt-3">
                {{ \App\Models\Farm::count() }}
            </p>

            <p class="text-sm text-gray-500 mt-2">
                Registered farms
            </p>

        </div>

        <div class="bg-blue-50 rounded-xl p-5">

            <h3 class="font-semibold text-blue-700">
                🌱 Crops
            </h3>

            <p class="text-4xl font-bold mt-3">
                {{ \App\Models\Crop::count() }}
            </p>

            <p class="text-sm text-gray-500 mt-2">
                Active crops
            </p>

        </div>

        <div class="bg-purple-50 rounded-xl p-5">

            <h3 class="font-semibold text-purple-700">
                🤖 AI Sessions
            </h3>

            <p class="text-4xl font-bold mt-3">
                {{ \App\Models\AIConversation::count() }}
            </p>

            <p class="text-sm text-gray-500 mt-2">
                AI interactions
            </p>

        </div>

    </div>

    <div class="mt-8 border-2 border-dashed border-gray-300 rounded-xl h-72 flex items-center justify-center">

        <div class="text-center">

            <div class="text-6xl mb-4">
                📊
            </div>

            <h3 class="text-xl font-bold">
                Analytics Chart
            </h3>

            <p class="text-gray-500 mt-2">
                Chart.js integration will display farm growth,
                crop trends, AI usage, and production statistics here.
            </p>

        </div>

    </div>

</div>