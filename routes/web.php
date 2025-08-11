<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// PageCreateNewDepartments
Route::controller(DepartmentController::class)->group(function(){
    Route::get("PageCreateNewDepartments" , "PageCreateNewDepartments")->name('PageCreateNewDepartments');
    Route::post("CreateNewDepartments" , 'CreateNewDepartments')->name('CreateNewDepartments');
    Route::get("Departments" ,"Departments")->name("Departments");
    Route::get("EditDepartment-{Depart_id}" ,'EditDepartment' )->name("EditDepartment");
    Route::post("UpdateDepartment-{Depart_id}" , "UpdateDepartment")->name("UpdateDepartment");
    Route::get("Products-{Depart_id?}" , "Products")->name('Products');
});

Route::controller(ProductController::class)->group(function(){
    Route::get("PageCreateNewProduct" , "PageCreateNewProduct")->name("PageCreateNewProduct");
    Route::post("CreateNewProduct" , "CreateNewProduct")->name('CreateNewProduct');
    Route::get("AllProducts" , "Products")->name('Products');
    Route::get("EditProduct-{pro_id} " ,'EditProduct')->name('EditProduct');
    Route::post("UpdateProduct-{pro_id}" , "UpdateProduct")->name('UpdateProduct');
    Route::get("ShowOneProduct-{ShPro_id}" , "ShowOneProduct")->name("ShowOneProduct");
    Route::get("Cart-{pro_id}" , "Cart")->name("Cart");
    Route::post("CartPost-{pro_id}" , "CartPost")->name("CartPost");
    Route::get("PDFCartProduct-{pro_id}" ,"PDFCartProduct" )->name('PDFCartProduct');
});

Route::controller(UserController::class)->group(function(){
    Route::get("Users" , "Users")->name("Users");
    Route::get("Orders-{user_id?}" , "Orders")->name('Orders');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
