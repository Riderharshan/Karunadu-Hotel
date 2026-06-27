<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model {
    protected $fillable = ['request_number','user_id','booking_id','service_id','room_number','description','amount','status','assigned_to','scheduled_at','completed_at','staff_notes'];
    protected $casts = ['scheduled_at'=>'datetime','completed_at'=>'datetime','amount'=>'decimal:2'];
    protected static function boot() {
        parent::boot();
        static::creating(fn($m) => $m->request_number = 'SRV-'.strtoupper(uniqid()));
    }
    public function user() { return $this->belongsTo(User::class); }
    public function service() { return $this->belongsTo(Service::class); }
    public function booking() { return $this->belongsTo(Booking::class); }
    public function assignedStaff() { return $this->belongsTo(User::class, 'assigned_to'); }
}
