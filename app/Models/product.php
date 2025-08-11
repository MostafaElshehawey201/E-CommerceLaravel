<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $fillable =[
        "name" , "image" , "price" , "quantity" , "description" ,"department_id" , "user_id" 
    ];

    public function department(){
        return $this->belongsTo(department::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function carts(){
        return $this->hasMany(Cart::class);
    }
}
