<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use mysql_xdevapi\Exception;

class BrandController extends Controller
{
    public function index(){//تستخدم دالة الفهرس لارجاع جميع العلامات التجارية
       // $Brand=Brand::paginate(10);
        $Brand=Brand::all();
        return response($Brand,201);
    }
    public function show( $id){
        $brand=Brand::find($id);
        if($brand){
            return response($brand,201);
        }else{
            return response()->json('Brand not found');
        }

    }
    public function store(Request $request) {

            $fields = $request->validate([
                'name' => 'required|string|unique:brands,name'
            ]);
            if ($fields){
            $brand = Brand::create([
                'name' => $fields['name']
            ]);

            return response()->json($brand, 201);}else{

            return response()->json(['error' => 'Something went wrong. Please try again later.'], 500);}
        }

    public function Brand_update(Request $request,$id){
        $fields=$request->validate([
                'name'=>'required'
            ]);
            $brand=Brand::find($id);
            $brand->update([
                'name'=>$fields['name']
            ]);
            return response($brand,201);
    }
    public function destroy($id){
      return Brand::destroy($id);
    }

//    public function destroy($id){
//        $brand = Brand::find($id);
//        if ($brand) {
//            $brand->delete();
//        } else {
//            return response('not fond', 500);
//        }
//        }
}
