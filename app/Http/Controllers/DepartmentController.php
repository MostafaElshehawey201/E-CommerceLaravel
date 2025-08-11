<?php

namespace App\Http\Controllers;

use App\Models\product;
use App\Models\department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;


class DepartmentController extends Controller
{
    public function PageCreateNewDepartments()
    {
        return view("Departments.PageCreateNewDepartments");
    }
    public function CreateNewDepartments(Request $request)
    {
        // validation 
        $request->validate([
            "name" => "required|string",
            "description" => "required|string",
            "image" => "required",
        ]);
        // hasFile   -> true / false
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/image'), $imageName);
        }

        $user_id = Auth::user()->id;

        $department = department::create([
            "name" => $request->name,
            "description" => $request->description,
            "image" => $imageName,
            "user_id" => $user_id,
        ]);
        if ($department) {
            session('success', "تم اضافة قسم جديد بنجاح");
            return view("Departments.PageCreateNewDepartments");
        } else {
            session('error', "لم نتمكن من انشاء القسم");
            return view("Departments.PageCreateNewDepartments");
        }
    }
    public function Departments()
    {
        $Departments = department::get();
        return view("Departments.Departments", ["Departments" => $Departments]);
    }

    public function EditDepartment($Depart_id)
    {
        $Departments = department::get()->where('id', $Depart_id);
        return view("Departments.EditDepartments", ["Departments" => $Departments]);
    }
    public function UpdateDepartment(Request $request, $Depart_id)
    {
        $request->validate([
            "name" => "string",
            "description" => "string",
        ]);
        $user_id = Auth::user()->id;
        if ($request->hasFile('image')) {
            $imageOld = department::get()->where('id' , $Depart_id);
            // دا مكنتش عارفة اخد بالي منة
            File::delete(public_path("uploads/image" , $imageOld));
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/image'), $imageName); 
        }
        //حوار ان اجيب الحاجة ال انا عايزها بس دا كان تاية مني 
        $departmentUpdate = department::findOrFail($Depart_id);
        $departmentUpdate->update([
            "name" => $request->name,
            "description" => $request->description,
            "user_id" => $user_id,
            "image" =>$imageName,
        ]);
        $Departments = department::get();
        session()->flash("success" , "تم التحدديث بنجاح") ;
        return view("Departments.EditDepartments" , ["Departments" => $Departments]);
    }

    public function Products($Depart_id = null){
        $Department = department::findOrFail($Depart_id);
        $Department_id = $Department->id;
        if($Depart_id){
            $products = product::get()->where('department_id' ,$Department_id);
            return view("Products.Products" , ["products"=>$products]);
        }else{
            $products =product::all();
            return view("Products.Products" , ["products"=>$products]);
        }
    }
   
}
