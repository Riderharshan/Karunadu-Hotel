<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StaffCallRequest extends Model {
    protected $fillable = ['user_id','booking_id','room_number','request_type','message','status','handled_by','acknowledged_at','completed_at'];
    protected $casts = ['acknowledged_at'=>'datetime','completed_at'=>'datetime'];
    public function user() { return $this->belongsTo(User::class); }
    public function booking() { return $this->belongsTo(Booking::class); }
    public function handler() { return $this->belongsTo(User::class, 'handled_by'); }
}
