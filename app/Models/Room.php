<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'room_number', 'room_type_id', 'floor_number', 'ac_type',
        'price_per_night', 'price_per_week', 'price_per_month',
        'status', 'description', 'features', 'is_featured', 'size_sqft', 'rating'
    ];

    protected $casts = [
        'features' => 'array',
        'is_featured' => 'boolean',
        'price_per_night' => 'decimal:2',
        'price_per_week' => 'decimal:2',
        'price_per_month' => 'decimal:2',
    ];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function images()
    {
        return $this->hasMany(RoomImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(RoomImage::class)->where('is_primary', true);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function isAvailable(string $checkIn, string $checkOut): bool
    {
        if ($this->status !== 'available') return false;

        $conflicting = $this->bookings()
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->where(function ($q) use ($checkIn, $checkOut) {
                $q->whereBetween('check_in', [$checkIn, $checkOut])
                  ->orWhereBetween('check_out', [$checkIn, $checkOut])
                  ->orWhere(function ($q) use ($checkIn, $checkOut) {
                      $q->where('check_in', '<=', $checkIn)
                        ->where('check_out', '>=', $checkOut);
                  });
            })->count();

        return $conflicting === 0;
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $primary = $this->images()->where('is_primary', true)->first()
            ?? $this->images()->first();

        if ($primary) {
            return asset('storage/' . $primary->image_path);
        }
        return asset('assets/images/room-placeholder.jpg');
    }

    public function getAverageRatingAttribute(): float
    {
        return $this->reviews()->where('status', 'approved')->avg('overall_rating') ?? 0;
    }
}
