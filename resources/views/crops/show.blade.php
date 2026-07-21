<x-app-layout>

    <div class="max-w-6xl mx-auto">

        <div class="flex justify-between items-center mb-8">

            <div>

                <h1 class="text-3xl font-bold">
                    🌱 {{ $crop->crop_name }}
                </h1>

                <p class="text-gray-500 mt-2">
                    Crop Details & AI Analysis
                </p>

            </div>

            <a href="{{ route('crops.edit', $crop) }}"
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-xl">

                Edit Crop

            </a>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <div class="bg-white rounded-2xl shadow-lg p-6">

                <h2 class="text-xl font-bold mb-6">
                    🌾 Crop Information
                </h2>

                <table class="w-full">

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Farm</td>
                        <td>{{ $crop->farm->farm_name ?? '-' }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Crop Name</td>
                        <td>{{ $crop->crop_name }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Crop Type</td>
                        <td>{{ $crop->crop_type }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Growth Stage</td>
                        <td>{{ $crop->growth_stage }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Planting Date</td>
                        <td>{{ $crop->planting_date }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Expected Harvest</td>
                        <td>{{ $crop->harvest_date }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Water Requirement</td>
                        <td>{{ $crop->water_requirement }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-3 font-semibold">Fertilizer</td>
                        <td>{{ $crop->fertilizer }}</td>
                    </tr>

                    <tr>
                        <td class="py-3 font-semibold">Status</td>
                        <td>
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                {{ ucfirst($crop->status) }}
                            </span>
                        </td>
                    </tr>

                </table>

            </div>

            <div class="space-y-6">

                <div class="bg-white rounded-2xl shadow-lg p-6">

                    <h2 class="text-xl font-bold mb-4">
                        🤖 AI Crop Analysis
                    </h2>

                    <div class="bg-green-100 text-green-700 rounded-xl p-4">

                        AI disease detection, fertilizer recommendation,
                        and yield prediction will appear here.

                    </div>

                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6">

                    <h2 class="text-xl font-bold mb-4">
                        📈 Growth Progress
                    </h2>

                    <div class="bg-blue-100 text-blue-700 rounded-xl p-4">

                        Crop growth timeline and progress chart
                        will be displayed here.

                    </div>

                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6">

                    <h2 class="text-xl font-bold mb-4">
                        🌦 Weather Recommendation
                    </h2>

                    <div class="bg-yellow-100 text-yellow-700 rounded-xl p-4">

                        Weather-based farming recommendations
                        will appear here.

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>