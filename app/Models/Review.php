<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Review extends Model {
    protected $fillable = ['user_id','booking_id','room_id','overall_rating','cleanliness_rating','service_rating','food_rating','value_rating','title','review_text','images','status','admin_reply','approved_at'];
    protected $casts = ['images'=>'array','approved_at'=>'datetime'];
    public function user() { return $this->belongsTo(User::class); }
    public function room() { return $this->belongsTo(Room::class); }
    public function booking() { return $this->belongsTo(Booking::class); }
}
