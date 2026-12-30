<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $attributes = [
        'role' => 'tenant',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Redirect users according to their account role
    public function accountRoute(): string
    {
        return match ($this->role) {
            'tenant' => 'home',
            'landlord' => 'landlord.dashboard',
            'admin' => 'admin.dashboard',
            default => abort(403, 'This account has an invalid role.'),
        };
    }

    // Properties listed by this user
    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }

    // Bookings made by this user
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Properties saved by this user
    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    // Inquiries made by this user
    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    // Reports submitted by this user
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
