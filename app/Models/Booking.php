<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_number', 'user_id', 'room_id', 'check_in', 'check_out',
        'total_nights', 'adults', 'children', 'room_price', 'service_charges',
        'tax_amount', 'discount_amount', 'total_amount', 'paid_amount',
        'balance_amount', 'status', 'payment_status', 'special_requests',
        'cancellation_reason', 'cancelled_at', 'cancelled_by', 'admin_notes', 'source'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'cancelled_at' => 'datetime',
        'room_price' => 'decimal:2',
        'service_charges' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance_amount' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($booking) {
            $booking->booking_number = self::generateBookingNumber();
        });
    }

    private static function generateBookingNumber(): string
    {
        $year = date('Y');
        $count = self::whereYear('created_at', $year)->count() + 1;
        return 'KRN-' . $year . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        $badges = [
            'pending' => 'warning',
            'confirmed' => 'success',
            'checked_in' => 'info',
            'checked_out' => 'secondary',
            'cancelled' => 'danger',
            'no_show' => 'dark',
        ];
        return $badges[$this->status] ?? 'secondary';
    }

    public function calculateTotals(): void
    {
        $this->total_nights = $this->check_in->diffInDays($this->check_out);
        $this->room_price = $this->room->price_per_night * $this->total_nights;
        $this->tax_amount = ($this->room_price + $this->service_charges) * 0.18;
        $this->total_amount = $this->room_price + $this->service_charges + $this->tax_amount - $this->discount_amount;
        $this->balance_amount = $this->total_amount - $this->paid_amount;
    }
}
