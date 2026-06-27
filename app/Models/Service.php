<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Service extends Model {
    protected $fillable = ['name','slug','description','price','icon','image','type','is_active'];
    protected $casts = ['is_active'=>'boolean','price'=>'decimal:2'];
    public function requests() { return $this->hasMany(ServiceRequest::class); }
}
