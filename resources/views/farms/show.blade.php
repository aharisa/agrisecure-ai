<x-app-layout>

    <div class="max-w-6xl mx-auto">

        <div class="flex justify-between items-center mb-8">

            <div>

                <h1 class="text-3xl font-bold">
                    🌾 {{ $farm->farm_name }}
                </h1>

                <p class="text-gray-500 mt-2">
                    Farm Details & AI Overview
                </p>

            </div>

            <a href="{{ route('farms.edit', $farm) }}"
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-xl">

                Edit Farm

            </a>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <div class="bg-white rounded-2xl shadow-lg p-6">

                <h2 class="text-xl font-bold mb-6">
                    📋 Farm Information
                </h2>

                <table class="w-full">

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Farm Name</td>
                        <td>{{ $farm->farm_name }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Farm Code</td>
                        <td>{{ $farm->farm_code }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Country</td>
                        <td>{{ $farm->country }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">State</td>
                        <td>{{ $farm->state }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">LGA</td>
                        <td>{{ $farm->lga }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Ward</td>
                        <td>{{ $farm->ward }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Address</td>
                        <td>{{ $farm->address }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Farm Size</td>
                        <td>{{ $farm->farm_size }} {{ $farm->size_unit }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Soil Type</td>
                        <td>{{ $farm->soil_type }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Irrigation</td>
                        <td>{{ $farm->irrigation }}</td>
                    </tr>

                    <tr>
                        <td class="py-3 font-semibold">Status</td>
                        <td>
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                {{ ucfirst($farm->status) }}
                            </span>
                        </td>
                    </tr>

                </table>

            </div>

            <div class="space-y-6">

                <div class="bg-white rounded-2xl shadow-lg p-6">

                    <h2 class="text-xl font-bold mb-4">
                        📍 GPS Coordinates
                    </h2>

                    <p><strong>Latitude:</strong> {{ $farm->latitude }}</p>
                    <p class="mt-2"><strong>Longitude:</strong> {{ $farm->longitude }}</p>

                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6">

                    <h2 class="text-xl font-bold mb-4">
                        🤖 AI Farm Health
                    </h2>

                    <div class="bg-green-100 text-green-700 rounded-xl p-4">

                        AI analysis will appear here after
                        AI integration.

                    </div>

                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6">

                    <h2 class="text-xl font-bold mb-4">
                        🌦 Weather Information
                    </h2>

                    <div class="bg-blue-100 text-blue-700 rounded-xl p-4">

                        Live weather data will be displayed here.

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>