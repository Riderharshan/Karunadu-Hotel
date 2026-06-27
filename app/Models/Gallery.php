<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model {
    protected $table = 'gallery';
    protected $fillable = ['title','image_path','category','description','is_active','sort_order'];
    protected $casts = ['is_active'=>'boolean'];
    public function getImageUrlAttribute() { return asset('storage/'.$this->image_path); }
}
