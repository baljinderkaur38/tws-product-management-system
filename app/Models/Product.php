<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   protected $fillable = ['category_id', 'slug','name', 'description', 'price', 'image'];
   public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }
}
