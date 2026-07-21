<div class="bg-white rounded-2xl shadow-lg p-6">

    <div class="flex items-center justify-between mb-6">

        <div>

            <h2 class="text-2xl font-bold">
                📷 Live Crop Scanner
            </h2>

            <p class="text-gray-500 mt-2">
                Detect crop diseases instantly using your device camera.
            </p>

        </div>

        <div class="text-6xl">
            📸
        </div>

    </div>

    <div class="bg-gradient-to-r from-green-50 to-emerald-100 rounded-xl p-6">

        <div class="grid lg:grid-cols-2 gap-8 items-center">

            <div>

                <h3 class="text-xl font-semibold mb-4">
                    AI Crop Disease Detection
                </h3>

                <ul class="space-y-3 text-gray-700">

                    <li>✅ Live Camera Scanner</li>

                    <li>🦠 Detect Crop Diseases</li>

                    <li>💊 AI Treatment Suggestions</li>

                    <li>📊 Save Scan History</li>

                    <li>🔔 Smart Alerts</li>

                </ul>

                <div class="mt-8 flex flex-wrap gap-4">

                    <a href="{{ route('scanner.index') }}"
                       class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold transition">

                        📷 Open Scanner

                    </a>

                    <a href="{{ route('scanner.history') }}"
                       class="border border-green-600 text-green-700 hover:bg-green-50 px-6 py-3 rounded-xl font-semibold transition">

                        📜 Scan History

                    </a>

                </div>

            </div>

            <div>

                <div
                    class="aspect-video rounded-2xl border-4 border-dashed border-green-300 bg-white flex flex-col items-center justify-center">

                    <div class="text-7xl mb-4">
                        📸
                    </div>

                    <h3 class="font-bold text-lg">

                        Ready to Scan

                    </h3>

                    <p class="text-gray-500 mt-2 text-center px-6">

                        Open your camera and point it at a crop leaf for instant AI-powered disease detection.

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>