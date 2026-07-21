<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FarmController;
use App\Http\Controllers\CropController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScannerController;
use App\Http\Controllers\CropScannerController;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/camera-test', 'camera-test');
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('farms', FarmController::class);

    Route::resource('crops', CropController::class);

    Route::get('/weather', [WeatherController::class, 'index'])
        ->name('weather.index');

    Route::get('/weather/latest', [WeatherController::class, 'latest'])
        ->name('weather.latest');

    Route::get('/ai', [AIController::class, 'index'])
        ->name('ai.index');

    Route::post('/ai', [AIController::class, 'store'])
        ->name('ai.store');

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post(
        '/notifications/{notification}/read',
        [NotificationController::class, 'markAsRead']
    )->name('notifications.read');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/scanner', [CropScannerController::class, 'index'])
        ->name('scanner.index');

    Route::post('/scanner/analyze', [CropScannerController::class, 'analyze'])
        ->name('scanner.analyze');

    Route::get('/scanner/history', [CropScannerController::class, 'history'])
        ->name('scanner.history');

});

    
require __DIR__.'/auth.php';