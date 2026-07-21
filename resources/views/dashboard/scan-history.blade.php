<div class="bg-white rounded-2xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-6">

        <h2 class="text-xl font-bold">
            🌿 Recent Crop Scans
        </h2>

        <a href="#"
           class="text-green-600 font-semibold hover:underline">

            View All

        </a>

    </div>

    @php

        $scans = \App\Models\CropScan::latest()
                    ->take(5)
                    ->get();

    @endphp

    @forelse($scans as $scan)

        <div class="flex justify-between items-center py-4 border-b">

            <div>

                <div class="flex items-center gap-2">

                    <h3 class="font-semibold text-lg">

                        {{ $scan->crop_name }}

                    </h3>

                    @if($scan->healthy)

                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">

                            Healthy

                        </span>

                    @else

                        <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full">

                            {{ $scan->disease }}

                        </span>

                    @endif

                </div>

                <div class="text-sm text-gray-500 mt-1">

                    Confidence:
                    {{ $scan->confidence ?? 0 }}%

                    •

                    {{ $scan->created_at->diffForHumans() }}

                </div>

            </div>

            <div class="text-right">

                @if($scan->healthy)

                    <div class="text-3xl">
                        ✅
                    </div>

                @else

                    @switch($scan->severity)

                        @case('Low')

                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                Low
                            </span>

                            @break

                        @case('Medium')

                            <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm">
                                Medium
                            </span>

                            @break

                        @case('High')

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                High
                            </span>

                            @break

                        @default

                            <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                                Unknown
                            </span>

                    @endswitch

                @endif

            </div>

        </div>

    @empty

        <div class="text-center py-12">

            <div class="text-6xl mb-4">

                📷

            </div>

            <h3 class="text-xl font-bold mb-2">

                No Crop Scans Yet

            </h3>

            <p class="text-gray-500 mb-6">

                Start scanning your crops to build your disease history
                and receive AI-powered farming recommendations.

            </p>

            <a href="{{ route('scanner.index') }}"
               class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold">

                🌿 Open AI Scanner

            </a>

        </div>

    @endforelse

</div>