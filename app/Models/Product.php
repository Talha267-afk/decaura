<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Product extends Model
{
    use sluggable;


    public function category(){
        return $this->hasOne(Category::class,'id','category_id');
    }
    protected $guarded = [

    ];

    public function sluggable(): array
    {
        return[
            'slug' => [
                'source' => ['name']
            ]
        ];
    }
    protected $casts=[
        'size'=>'array',
        'price'=>'array'
    ];
    public function isInWishlist()
{
    return Wishlist::where('user_id', auth()->id())->where('product_id', $this->id)->exists();
}

}
