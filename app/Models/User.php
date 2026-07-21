<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\CropScan;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'avatar',
        'country',
        'state',
        'language',
        'preferred_units',
        'role',
        'password',
        'lga',
        'farm_size',
        'farm_size_unit',
        'main_crop',
        'experience_level',
        
    ];

    /**
     * Hidden attributes.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * A user can own many farms.
     */
    public function farms()
    {
        return $this->hasMany(Farm::class);
    }

    /**
     * A user can have many AI conversations.
     */
    public function aiConversations()
    {
        return $this->hasMany(AIConversation::class);
    }

    /**
     * A user can receive many notifications.
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function cropScans()
{
    return $this->hasMany(CropScan::class);
}
}