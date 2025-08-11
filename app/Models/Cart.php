<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable =[
        "name" , "price" , "quantity" , "description" , "user_id" , "department_id" , "product_id"
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function product(){
        return $this->belongsTo(product::class);
    }
    public function department(){
        return $this->belongsTo(department::class);
    }
}
