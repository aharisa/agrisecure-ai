<x-app-layout>

<div class="max-w-7xl mx-auto py-8">

    <h1 class="text-3xl font-bold mb-8">
        🌦 Weather Center
    </h1>

    @if($weather['success'])

        @php
            $w = $weather['data'];
        @endphp

        <div class="bg-white rounded-2xl shadow-lg p-8">

            <h2 class="text-2xl font-bold">
                {{ $w['name'] }}
            </h2>

            <p class="text-5xl mt-4">
                {{ round($w['main']['temp']) }}°C
            </p>

            <p class="mt-2 text-gray-600">
                {{ ucfirst($w['weather'][0]['description']) }}
            </p>

            <div class="grid grid-cols-3 gap-6 mt-8">

                <div>
                    <h3 class="font-semibold">
                        Humidity
                    </h3>

                    {{ $w['main']['humidity'] }}%
                </div>

                <div>
                    <h3 class="font-semibold">
                        Wind
                    </h3>

                    {{ $w['wind']['speed'] }} m/s
                </div>

                <div>
                    <h3 class="font-semibold">
                        Pressure
                    </h3>

                    {{ $w['main']['pressure'] }}
                </div>

            </div>

        </div>

    @else

        <div class="bg-red-100 text-red-700 p-6 rounded-xl">

            {{ $weather['message'] }}

        </div>

    @endif

</div>

</x-app-layout>
