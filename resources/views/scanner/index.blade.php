<x-app-layout>

<div class="max-w-7xl mx-auto px-6 py-8">

    <!-- Header -->
    <div class="mb-8">

        <h1 class="text-4xl font-bold text-green-700">
            🌿 AI Crop Scanner
        </h1>

        <p class="text-gray-500 mt-2">
            Capture a crop leaf and let AgriSecure AI detect diseases instantly.
        </p>

    </div>

    <div class="grid lg:grid-cols-3 gap-8">

        <!-- LEFT -->

        <div class="lg:col-span-2">

            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

                <!-- Preview -->

                <div
                    class="relative bg-gray-100 flex items-center justify-center"
                    style="height:600px;">

                    <!-- Placeholder -->

                    <div
                        id="placeholder"
                        class="text-center">

                        <div class="text-8xl">
                            🌿
                        </div>

                        <h2 class="text-2xl font-bold mt-6">

                            No Image Selected

                        </h2>

                        <p class="text-gray-500 mt-3">

                            Tap the button below to open your camera.

                        </p>

                    </div>

                    <!-- Preview -->

                    <img
                        id="preview"
                        class="hidden absolute inset-0 w-full h-full object-cover">

                </div>

                <!-- Controls -->

                <div class="p-8">

                    <input
                        id="cameraInput"
                        type="file"
                        accept="image/*"
                        capture="environment"
                        class="hidden">

                    <div class="grid md:grid-cols-2 gap-4">

                        <button

                            id="openCamera"

                            class="w-full bg-green-600 hover:bg-green-700 text-white rounded-xl py-4 font-bold text-lg transition">

                            📷 Open Camera

                        </button>

                        <button

                            id="analyzeBtn"

                            class="hidden w-full bg-blue-600 hover:bg-blue-700 text-white rounded-xl py-4 font-bold text-lg transition">

                            🤖 Analyze Crop

                        </button>

                    </div>

                </div>

            </div>

        </div>

        <!-- RIGHT -->

        <div>

            <div class="bg-white rounded-3xl shadow-xl p-8">

                <h2 class="text-2xl font-bold mb-6">

                    AI Status

                </h2>

                <div
                    id="loading"
                    class="hidden">

                    <div class="flex items-center gap-4">

                        <div
                            class="w-10 h-10 rounded-full border-4 border-green-500 border-t-transparent animate-spin">
                        </div>

                        <div>

                            <h3 class="font-bold">

                                AI Processing...

                            </h3>

                            <p class="text-gray-500">

                                Please wait...

                            </p>

                        </div>

                    </div>

                </div>

                <div id="idle">

                    <div class="text-center py-10">

                        <div class="text-7xl">

                            🤖

                        </div>

                        <h3 class="text-xl font-bold mt-5">

                            Ready

                        </h3>

                        <p class="text-gray-500 mt-3">

                            Capture a crop image and AgriSecure AI will identify diseases, treatments and recommendations.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Result -->

    <div
        id="result"
        class="mt-10">
    </div>

</div>

<script src="{{ asset('js/scanner.js') }}"></script>

</x-app-layout>