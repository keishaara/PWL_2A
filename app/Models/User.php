<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',     
        'npm',  
        'major',
        'semester',
        'phone',
        'avatar',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    
    // wishlist menggunakan tabel histories yang sudah ada (action = 'bookmark', description = id event)
    public function bookmarkedEventIds(): array
    {
        return \App\Models\History::where('user_id', $this->id)
            ->where('action', 'bookmark')
            ->pluck('description')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function organization()
    {
        return $this->hasOne(Organization::class);
    }

    public function inAppNotifications()
    {
        return $this->hasMany(Notification::class);
    }
}
