<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\product;
use App\Models\department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    public function PageCreateNewProduct(){
        $departments = department::get();
        return view("Products.PageCreateNewProduct" , ["departments"=>$departments]);
    }

    public function CreateNewProduct(Request $request){
        $request->validate([
            "name" => "string|required",
            "image" => "required",
            "price" => "required|numeric",
            "quantity"=>"required|numeric",
            "description" => "string",
        ]);
        $user_id = Auth::user()->id;
        if($request->hasFile('image')){
            $image = time() . "." . $request->image->extension();
            $request->image->move(public_path("uploads/imageProducts") , $image);
        }

        $productsCreate = product::create([
            "name" => $request->name,
            "image" => $image,
            "price" => $request->price,
            "quantity" => $request->quantity,
            "description"=>$request->description,
            "department_id" => $request->department_id,
            "user_id" => $user_id,
        ]);
        if($productsCreate){
            session()->flash('success' , "تم انشاء المنتج بنجاح");
            $departments = department::get();
            return view("Products.PageCreateNewProduct" , ['departments' => $departments]);
        }else{
            session()->flash('error' , " لم نتمكن من انشاء المنتج  ");
            $departments = department::get();
            return view("Products.PageCreateNewProduct" , ['departments' => $departments]);
        }

    }
    public function Products(){
        $products = product::get();
        return view("Products.Products" , ["products" => $products]);
    }

    public function EditProduct($pro_id){
        $departments = department::get();
        $products = product::get()->where('id' , $pro_id);
        return view("Products.EditProduct" , ['departments'=> $departments , "products"=>$products]);
    }
     public function UpdateProduct(Request $request , $pro_id){
        $departments = department::get();
        $products = product::get()->where('id' , $pro_id);
        $request->validate([
            "name" => "required|string",
            "price" => "required|numeric",
            "image" => "required|image|mimes:png,jpg,jpeg,jif,jifi,ifij",
            "quantity" => "required|numeric",
            "description"=>"required|string",
            "department_id"=>"required",
        ]);
        $user_id = Auth::user()->id;
        $updateData = product::findOrFail($pro_id);
        $imageOld = $updateData->image;
        if($request->hasFile("image")){
            File::delete(public_path("uploads/imageProducts/"), $imageOld);
            $imagePath = time() . "." . $request->image->extension();
            $request->image->move(public_path('uploads/imageProducts/'), $imagePath);
        }
        $updateData->update([
        "name" => $request->name ,
        "price" => $request->price,
        "quantity" => $request->quantity,
        "description" => $request->description,
        "image" => $imagePath,
        "user_id" => $user_id,
        "department_id" => $request->department_id,
        ]);

        session()->flash("success" , "تم تحديث البيانات بنجاح");
        return view("Products.EditProduct" , ["departments"=>$departments , "products"=>$products]);

    } 
    public function ShowOneProduct($ShPro_id){
        $ShowOneProduct = product::get()->where('id' , $ShPro_id);
        return view("Products.ShowOneProduct" , ["ShowOneProduct"=>$ShowOneProduct]);
    }

    public function Cart($pro_id){
        $ShowOneProduct = product::get()->where('id' , $pro_id);
        return view("Products.CartProduct" , ["ShowOneProduct"=>$ShowOneProduct]);
    }

    public function CartPost(Request $request , $pro_id){
        $products = product::get()->where("id" , $pro_id);
        foreach($products as $product){
            $department_id = $product->department_id;
        }
        $ShowOneProduct = product::findOrFail($pro_id);
        $product_id = $ShowOneProduct->id;
        $user_id = Auth::user()->id;
        $Cart = Cart::create([
            "name" => $ShowOneProduct->name,
            "price" =>($ShowOneProduct->price * $request->quantity),
            "quantity" => $request->quantity,
            "description" => $ShowOneProduct->description,
            "user_id"=>$user_id,
            "product_id" => $product_id,
            "department_id" => $department_id,
        ]);
        // dd($data);
        if($request->quantity < $product->quantity){
            $data =$product->quantity -= $request->quantity;
            $ShowOneProduct->update([
                "quantity" => $data ,
            ]);
            return redirect()->back()->with("success" , "  تم حجز طلبك بنجاح");
        }elseif($product->quantity == 1){
            return redirect()->back()->with("error" , "الكمية غير متوفرة");
        };
      
    }

    public function PDFCartProduct($pro_id){
        $user_id = Auth::user()->id;
        $CartOrders = Cart::where("user_id" , $user_id)->firstOrFail();
        $pdf = pdf::loadView("Products.DataCart" , ["CartOrders"=>$CartOrders]);
        return $pdf->download("DataCart-".$CartOrders->id.".pdf");
    }
        

}
