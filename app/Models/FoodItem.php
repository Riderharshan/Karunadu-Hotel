<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class FoodItem extends Model {
    protected $fillable = ['category_id','name','description','price','image','type','is_available','is_featured','prep_time_minutes'];
    protected $casts = ['is_available'=>'boolean','is_featured'=>'boolean','price'=>'decimal:2'];
    public function category() { return $this->belongsTo(FoodCategory::class); }
    public function getImageUrlAttribute() {
        if ($this->image) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }
            if (str_starts_with($this->image, 'assets/')) {
                return asset($this->image);
            }
            return asset('storage/'.$this->image);
        }

        // Generate dynamic fallback based on item name slug
        $slug = \Illuminate\Support\Str::slug($this->name);
        
        $map = [
            'idli-vada'            => 'idli-vada.jpg',
            'masala-dosa'          => 'masala-dosa.jpg',
            'rava-upma'            => 'rava-upma.jpg',
            'kesari-bath'          => 'kesari-bath.jpg',
            'english-breakfast'    => 'english-breakfast.jpg',
            'bisi-bele-bath'       => 'bisi-bele-bath.jpg',
            'chicken-saagu'        => 'chicken-saagu.jpg',
            'jolada-rotti'         => 'jolada-rotti.jpg',
            'mutton-curry'         => 'mutton-curry.jpg',
            'paneer-butter-masala' => 'paneer-butter-masala.jpg',
            'chicken-biryani'      => 'chicken-biryani.jpg',
            'mutton-biryani'       => 'mutton-biryani.jpg',
            'vegetable-biryani'    => 'vegetable-biryani.jpg',
            'mysore-pak'           => 'mysore-pak.jpg',
            'dharwad-peda'         => 'dharwad-peda.jpg',
            'gulab-jamun'          => 'gulab-jamun.jpg',
            'ice-cream-platter'    => 'ice-cream-platter.jpg',
            'fresh-lime-soda'      => 'fresh-lime-soda.jpg',
            'filter-coffee'        => 'filter-coffee.jpg',
            'masala-chai'          => 'masala-chai.jpg',
            'tender-coconut'       => 'tender-coconut.jpg',
            'fresh-juice'          => 'fresh-juice.jpg',
            'chicken-65'           => 'chicken-65.jpg',
            'paneer-tikka'         => 'paneer-tikka.jpg',
            'gobi-manchurian'      => 'gobi-manchurian.jpg',
            'fish-fry'             => 'fish-fry.jpg',
            
            // Substring mappings for fallback
            'dosa'                 => 'masala-dosa.jpg',
            'rotti'                => 'akki-rotti.jpg',
            'upma'                 => 'rava-upma.jpg',
            'bath'                 => 'bisi-bele-bath.jpg',
            'biryani'              => 'chicken-biryani.jpg',
            'chicken'              => 'chicken-65.jpg',
            'mutton'               => 'mutton-curry.jpg',
            'fish'                 => 'fish-fry.jpg',
            'peda'                 => 'dharwad-peda.jpg',
            'pak'                  => 'mysore-pak.jpg',
            'jamun'                => 'gulab-jamun.jpg',
            'coffee'               => 'filter-coffee.jpg',
            'chai'                 => 'masala-chai.jpg',
            'coconut'              => 'tender-coconut.jpg',
            'juice'                => 'fresh-juice.jpg',
            'soda'                 => 'fresh-lime-soda.jpg',
            'paneer'               => 'paneer-butter-masala.jpg',
            'gobi'                 => 'gobi-manchurian.jpg',
        ];

        foreach ($map as $key => $filename) {
            if (str_contains($slug, $key)) {
                return asset('assets/images/food/' . $filename);
            }
        }

        return asset('assets/images/food/masala-dosa.jpg');
    }
}
