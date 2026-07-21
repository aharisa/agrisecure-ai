<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Farm extends Model
{
    protected $fillable = [
        'farm_name',
        'farm_code',
        'country',
        'state',
        'lga',
        'ward',
        'address',
        'latitude',
        'longitude',
        'farm_size',
        'size_unit',
        'soil_type',
        'irrigation',
        'status',
        'user_id',
    ];

    public function crops(): HasMany
    {
        return $this->hasMany(Crop::class);
    }

    public function cropScans()
{
    return $this->hasMany(CropScan::class);
}
}