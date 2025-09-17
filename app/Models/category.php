<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    //
    protected $guarded = [];

    public function produtc(){
        return $this->hasMany(produtc::class, 'categories_id');
    }
}
