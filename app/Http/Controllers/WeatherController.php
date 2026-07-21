<?php

namespace App\Http\Controllers;

use App\Services\WeatherService;

class WeatherController extends Controller
{
    public function __construct(
        protected WeatherService $weather
    ) {}

    public function index()
    {
        $user = auth()->user();

        $state = $user?->state ?: 'Abuja';
        $country = $user?->country ?: 'Nigeria';

        $weather = $this->weather->current(
            $state,
            $country
        );

        $forecast = $this->weather->forecast(
            $state,
            $country
        );

        return view('weather.index', [

            'weather' => $weather,

            'forecast' => $forecast,

            'location' => "{$state}, {$country}",

        ]);
    }

    public function latest()
    {
        $user = auth()->user();

        return response()->json(

            $this->weather->current(

                $user?->state ?: 'Abuja',

                $user?->country ?: 'Nigeria'

            )

        );
    }
}