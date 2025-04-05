<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){//تستخدم دالة الفهرس لارجاع جميع العلامات التجارية
        // $Brand=Brand::paginate(10);
        $category=Category::all();
        return response($category,201);
    }
    public function show( $id){
        $category=Category::find($id);
        if($category){
            return response($category,201);
        }else{
            return response()->json('Brand not found');
        }

    }
    public function store(Request $request) {

        $fields = $request->validate([
            'name' => 'required|string|unique:brands,name'
        ]);
        if ($fields){
            $category = Category::create([
                'name' => $fields['name']
            ]);

            return response()->json($category, 201);}else{

            return response()->json(['error' => 'Something went wrong. Please try again later.'], 500);}
    }

    public function Brand_update(Request $request,$id){
        $fields=$request->validate([
            'name'=>'required'
        ]);
        $category=Category::find($id);
        $category->update([
            'name'=>$fields['name']
        ]);
        return response($category,201);
    }
    public function destroy($id){
        return Category::destroy($id);
    }

}
