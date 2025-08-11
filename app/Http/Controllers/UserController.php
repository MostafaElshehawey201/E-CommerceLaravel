<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function Users(){
        $users = User::all();
        return view("Users.Users" , ["users"=>$users]);
    }

    public function Orders($user_id = null){
        $OrdersCart = Cart::get()->where('user_id' , $user_id);
        return view("Users.UsersOrder" ,["OrdersCart"=>$OrdersCart]);
    }
}
