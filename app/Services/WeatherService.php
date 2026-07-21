<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WeatherService
{
    protected string $baseUrl = 'https://api.openweathermap.org/data/2.5';

    /**
     * Current Weather
     */
    public function current(
        string $state = 'Abuja',
        string $country = 'Nigeria'
    ): array {

        $location = "{$state},{$country}";

        return Cache::remember(

            "weather_current_{$location}",

            now()->addMinutes(30),

            function () use ($location) {

                $response = Http::timeout(20)

                    ->get(

                        $this->baseUrl . '/weather',

                        [

                            'q' => $location,

                            'appid' => config('services.weather.api_key'),

                            'units' => 'metric',

                        ]

                    );

                if (!$response->successful()) {

                    return [

                        'success' => false,

                        'message' => 'Unable to fetch weather.',

                        'status' => $response->status(),

                    ];

                }

                return [

                    'success' => true,

                    'data' => $response->json(),

                ];

            }

        );
    }

    /**
     * 5-Day Forecast
     */
    public function forecast(
        string $state = 'Abuja',
        string $country = 'Nigeria'
    ): array {

        $location = "{$state},{$country}";

        return Cache::remember(

            "weather_forecast_{$location}",

            now()->addMinutes(30),

            function () use ($location) {

                $response = Http::timeout(20)

                    ->get(

                        $this->baseUrl . '/forecast',

                        [

                            'q' => $location,

                            'appid' => config('services.weather.api_key'),

                            'units' => 'metric',

                        ]

                    );

                if (!$response->successful()) {

                    return [

                        'success' => false,

                        'message' => 'Unable to fetch forecast.',

                        'status' => $response->status(),

                    ];

                }

                return [

                    'success' => true,

                    'data' => $response->json(),

                ];

            }

        );
    }
}