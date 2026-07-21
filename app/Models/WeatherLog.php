<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WeatherLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'farm_id',
        'temperature',
        'humidity',
        'rainfall',
        'wind_speed',
        'weather_condition',
        'recorded_at',
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
    ];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }
}