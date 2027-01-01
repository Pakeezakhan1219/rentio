<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'country',
        'city',
        'area',
        'address',
        'latitude',
        'longitude',
        'property_type',
        'bedrooms',
        'bathrooms',
        'area_size',
        'area_unit',
        'furnished',
        'rental_type',
        'price',
        'security_deposit',
        'advance_rent',
        'status',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'furnished' => 'boolean',
            'is_verified' => 'boolean',
            'price' => 'decimal:2',
            'security_deposit' => 'decimal:2',
            'advance_rent' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    protected function city(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Str::title(trim((string) $value)),
            set: fn ($value) => Str::title(trim((string) $value)),
        );
    }

    // Landlord who owns the property
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // All property images
    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)
            ->orderBy('sort_order');
    }

    // Primary cover image
    public function primaryImage(): HasMany
    {
        return $this->hasMany(PropertyImage::class)
            ->where('is_primary', true);
    }

    // Amenities attached to this property
    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(
            Amenity::class,
            'amenity_property'
        );
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}