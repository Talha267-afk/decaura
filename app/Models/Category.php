<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Category extends Model
{
    use sluggable;

    public function sluggable(): array
    {
        return[
            'slug' => [
                'source' => ['category']
            ]
        ];
    }
    protected $guarded = [

    ];
}
