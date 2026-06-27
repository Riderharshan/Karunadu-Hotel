<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class FoodCategory extends Model {
    protected $fillable = ['name','icon','is_active'];
    public function items() { return $this->hasMany(FoodItem::class, 'category_id'); }
}
