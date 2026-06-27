<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'phone', 'address', 'city', 'state', 'country',
        'profile_photo', 'role', 'status', 'password', 'date_of_birth',
        'gender', 'id_proof_type', 'id_proof_number',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'date_of_birth' => 'date',
    ];

    // Relationships
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function staffProfile()
    {
        return $this->hasOne(Staff::class);
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function foodOrders()
    {
        return $this->hasMany(FoodOrder::class);
    }

    public function callRequests()
    {
        return $this->hasMany(StaffCallRequest::class);
    }

    // Role helpers
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    // Accessors
    public function getProfilePhotoUrlAttribute(): string
    {
        if ($this->profile_photo) {
            return asset('storage/' . $this->profile_photo);
        }
        // Generate a name-based avatar slug (e.g. "Arjun Sharma" -> "arjun-sharma")
        $slug = strtolower(preg_replace('/\s+/', '-', trim($this->name ?? 'guest')));
        $avatarPath = public_path('assets/images/avatars/' . $slug . '.svg');
        if (file_exists($avatarPath)) {
            return asset('assets/images/avatars/' . $slug . '.svg');
        }
        return asset('assets/images/default-avatar.png');
    }

    public function getActiveBookingsCountAttribute(): int
    {
        return $this->bookings()->whereIn('status', ['confirmed', 'checked_in'])->count();
    }

    public function getUnreadNotificationsCountAttribute(): int
    {
        return $this->notifications()->where('is_read', false)->count();
    }
}
