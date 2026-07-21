<div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">

    <!-- Header -->
    <div class="flex items-center justify-between p-6 border-b">

        <div>

            <h2 class="text-xl md:text-2xl font-bold text-gray-800">
                🤖 AI Farm Advisor
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Powered by GPT-5.6
            </p>

        </div>

        <span class="px-4 py-2 rounded-full bg-green-100 text-green-700 text-xs font-bold">

            AI ONLINE

        </span>

    </div>

    <!-- AI Recommendation -->
    <div class="p-6">

        <div class="rounded-2xl bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 p-6">

            <div class="flex items-start gap-4">

                <div class="w-14 h-14 rounded-2xl bg-green-600 text-white flex items-center justify-center text-3xl">

                    🤖

                </div>

                <div class="flex-1">

                    <h3 class="font-bold text-green-700 text-lg">

                        Today's AI Recommendation

                    </h3>

                    <p class="mt-3 text-gray-700 leading-7">

                        Based on your farm activities and today's environmental
                        conditions, continue monitoring crop leaves for early
                        disease symptoms. Water crops during the early morning
                        or evening to reduce evaporation. Maintain proper field
                        sanitation and inspect plants regularly for pests.

                    </p>

                </div>

            </div>

        </div>

        <!-- Status Cards -->
        <div class="grid grid-cols-2 gap-4 mt-6">

            <div class="rounded-2xl bg-green-50 border border-green-200 p-5 text-center hover:shadow-md transition">

                <div class="text-4xl">

                    🌱

                </div>

                <h4 class="font-semibold mt-3">

                    Crop Health

                </h4>

                <p class="text-2xl font-bold text-green-600 mt-2">

                    Excellent

                </p>

            </div>

            <div class="rounded-2xl bg-yellow-50 border border-yellow-200 p-5 text-center hover:shadow-md transition">

                <div class="text-4xl">

                    🛡️

                </div>

                <h4 class="font-semibold mt-3">

                    Disease Risk

                </h4>

                <p class="text-2xl font-bold text-yellow-600 mt-2">

                    Low

                </p>

            </div>

        </div>

        <!-- AI Features -->
        <div class="grid grid-cols-2 gap-3 mt-6">

            <div class="rounded-xl bg-gray-50 p-4 text-center">

                <div class="text-3xl mb-2">
                    📷
                </div>

                <p class="text-sm font-semibold">

                    Crop Scanner

                </p>

            </div>

            <div class="rounded-xl bg-gray-50 p-4 text-center">

                <div class="text-3xl mb-2">
                    🌦️
                </div>

                <p class="text-sm font-semibold">

                    Weather AI

                </p>

            </div>

            <div class="rounded-xl bg-gray-50 p-4 text-center">

                <div class="text-3xl mb-2">
                    💊
                </div>

                <p class="text-sm font-semibold">

                    Treatment

                </p>

            </div>

            <div class="rounded-xl bg-gray-50 p-4 text-center">

                <div class="text-3xl mb-2">
                    🌾
                </div>

                <p class="text-sm font-semibold">

                    Farm Tips

                </p>

            </div>

        </div>

        <!-- Action Button -->
        <div class="mt-8">

            <a
                href="{{ route('ai.index') }}"
                class="flex items-center justify-center gap-3 w-full rounded-2xl bg-gradient-to-r from-green-600 to-emerald-500 hover:from-green-700 hover:to-emerald-600 text-white font-bold py-4 transition duration-300 shadow-lg">

                🤖 Open AI Assistant

            </a>

        </div>

    </div>

</div>