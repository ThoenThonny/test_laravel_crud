<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){
        $products = Product::all();
        return view('products.index',compact('products'));
    }
    public function create(){
        return view('products.create');
    }

    public function store(Request $request){
        $request->validate([
            'name'=>'required',
            'discription'=>'required',
            'price'=>'required|numeric|min:0',
            'image'=>'nullable|image|mimes:jpg,png,jepg|max:2048'
        ]);
        $product = new Product();
        $product->name = $request->name;
        $product->discription = $request->discription;
        $product->price= $request->price;
        if($request->hasFile('image')){
            $image_name = time(). '_' . $request->image->extension();
            $request->image->move(public_path('/images'),$image_name);
            $product->image = 'image/'. $image_name;
        }
        $product->save();
        return redirect()->route('products.index')
        ->with('success','Product Create Succfuly..');
    }

    public function show(){
        return view('products.index',compact('product'));
    }
}
