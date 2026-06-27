<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model {
    protected $fillable = ['invoice_number','booking_id','user_id','subtotal','tax_percentage','tax_amount','service_charge','discount','total','paid','balance','status','due_date','extra_charges'];
    protected $casts = ['extra_charges'=>'array','due_date'=>'date','subtotal'=>'decimal:2','total'=>'decimal:2','paid'=>'decimal:2','balance'=>'decimal:2'];
    protected static function boot() {
        parent::boot();
        static::creating(fn($m) => $m->invoice_number = 'INV-'.date('Y').'-'.str_pad(self::count()+1,5,'0',STR_PAD_LEFT));
    }
    public function booking() { return $this->belongsTo(Booking::class); }
    public function user() { return $this->belongsTo(User::class); }
}
