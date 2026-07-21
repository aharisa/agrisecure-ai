<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CropScan extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [

        'user_id',
        'farm_id',

        'crop_name',
        'crop_type',

        'healthy',
        'disease',
        'confidence',
        'severity',

        'symptoms',
        'treatment',
        'prevention',
        'fertilizer',
        'irrigation',
        'notes',

        'weather',
        'temperature',
        'humidity',

        'ai_model',
        'tokens_used',
        'response_time',

        'image_path',

        'country',
        'state',

        'raw_response',

    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [

            'healthy' => 'boolean',

            'confidence' => 'integer',

            'temperature' => 'decimal:2',

            'humidity' => 'integer',

            'tokens_used' => 'integer',

            'response_time' => 'decimal:2',

            'symptoms' => 'array',

            'treatment' => 'array',

            'prevention' => 'array',

            'fertilizer' => 'array',

            'raw_response' => 'array',

            'created_at' => 'datetime',

            'updated_at' => 'datetime',

        ];
    }

    /**
     * Owner of this scan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Farm scanned.
     */
    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class);
    }

    /**
     * Healthy badge.
     */
    public function getHealthStatusAttribute(): string
    {
        return $this->healthy
            ? 'Healthy'
            : 'Diseased';
    }

    /**
     * Confidence with %.
     */
    public function getConfidenceLabelAttribute(): string
    {
        return $this->confidence
            ? $this->confidence . '%'
            : 'Unknown';
    }

    /**
     * Severity badge color.
     */
    public function getSeverityColorAttribute(): string
    {
        return match ($this->severity) {

            'Low' => 'green',

            'Medium' => 'yellow',

            'High' => 'red',

            default => 'gray',

        };
    }

    /**
     * Latest scans scope.
     */
    public function scopeLatestFirst($query)
    {
        return $query->latest();
    }

    /**
     * Healthy scope.
     */
    public function scopeHealthy($query)
    {
        return $query->where('healthy', true);
    }

    /**
     * Diseased scope.
     */
    public function scopeDiseased($query)
    {
        return $query->where('healthy', false);
    }

    /**
     * High severity scope.
     */
    public function scopeCritical($query)
    {
        return $query->where('severity', 'High');
    }
}