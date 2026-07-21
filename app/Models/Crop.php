<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Crop extends Model
{
    protected $fillable = [
        'farm_id',
        'crop_name',
        'crop_type',
        'growth_stage',
        'planting_date',
        'harvest_date',
        'water_requirement',
        'fertilizer',
        'status',
    ];

    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class);
    }
}