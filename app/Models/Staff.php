<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'employee_id', 'role', 'department', 'salary',
        'joining_date', 'leaving_date', 'shift', 'status', 'address', 'emergency_contact'
    ];

    protected $casts = [
        'joining_date' => 'date',
        'leaving_date' => 'date',
        'salary' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($staff) {
            $staff->employee_id = 'EMP-' . str_pad(self::count() + 1, 4, '0', STR_PAD_LEFT);
        });
    }

    public function user() { return $this->belongsTo(User::class); }
    public function attendance() { return $this->hasMany(StaffAttendance::class); }
}
