<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class department extends Model
{
    protected $fillable =[
        "name" , "description" , "image", "user_id",
    ];

    public function users(){
        return $this->belongsToMany(User::class);
    }

    public function products(){
        return $this->hasMany(product::class);
    }

    public function Carts(){
        return $this->hasMany(Cart::class);
    }
}
