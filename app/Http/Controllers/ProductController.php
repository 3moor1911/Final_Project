<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use app\Models\Product;
use App\Models\Products;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    //

    public function index()
    {
        return view('/home');
    }
    public function categories()
    {
        return view('/categories');
    }
    public function read()
    {
        $products = Products::all();
        return view('product.read', compact('products'));
    }
    public function create()
    {
        return view('product.create');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'required'
        ]);
        $newProduct = Products::create($data);
        return redirect(route('product.read'));
    }

    public function update(Request $request, Products $products)
    {
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'required'
        ]);
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($products->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $products->update($data);
        return redirect(route('product.read'));
    }

public function delete($id) {
    // جلب المنتج والتأكد من وجوده
    $product = \App\Models\Products::findOrFail($id); 

    // حذف الصورة باستخدام المسار الكامل للكلاس لتجنب الخطأ
    if ($product->image) {
        \Illuminate\Support\Facades\Storage::disk('public')->delete($product->image);
    }

    $product->delete(); 
    return redirect()->route('product.read')->with('success', 'تم الحذف بنجاح');
}

    public function truncate()
    {
        Products::truncate();
        return redirect(route('product.read'));
    }
}
