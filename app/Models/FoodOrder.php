<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class FoodOrder extends Model {
    protected $fillable = ['order_number','user_id','booking_id','room_number','items','subtotal','tax','total','status','order_type','special_instructions'];
    protected $casts = ['items'=>'array','subtotal'=>'decimal:2','tax'=>'decimal:2','total'=>'decimal:2'];
    protected static function boot() {
        parent::boot();
        static::creating(fn($m) => $m->order_number = 'ORD-'.strtoupper(uniqid()));
    }
    public function user() { return $this->belongsTo(User::class); }
    public function booking() { return $this->belongsTo(Booking::class); }
}
