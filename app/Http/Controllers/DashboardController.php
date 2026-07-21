<?php

namespace App\Http\Controllers;

use App\Models\AIConversation;
use App\Models\Crop;
use App\Models\CropScan;
use App\Models\Farm;
use App\Models\WeatherLog;
use App\Models\User;
class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [

            // Statistics
            'totalFarms' => Farm::count(),
            'activeFarms' => Farm::where('status', 'active')->count(),
            'totalCrops' => Crop::count(),
            'totalScans' => CropScan::count(),
            'totalAIChats' => AIConversation::count(),
            'totalWeatherLogs' => WeatherLog::count(),
            'totalUsers' => User::count(),

            // Recent Data
            'recentFarms' => Farm::latest()->take(5)->get(),
            'recentCrops' => Crop::latest()->take(5)->get(),
            'recentScans' => CropScan::latest()->take(5)->get(),

        ]);
    }
}