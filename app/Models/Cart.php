<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    //
    protected $guarded = [];

    public function product(){
        return $this->belongsTo(category::class, 'categories_id');
    }

    public function cart(){
        return $this->hasMany(Cart::class, 'prducts_id');
    }
}
