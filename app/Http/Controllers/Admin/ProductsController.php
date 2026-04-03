<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\File\File;

class ProductsController extends Controller
{
    public function index()
    {

        $products = Product::with('category')->paginate(15);

        return view('admin.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.create', compact('categories',));
    }

    public function store(CreateProductRequest $request) {
        try {
            $product = new Product();
            $product->name = $request->name;
            $product->description = $request->description;
            $product->category_id = $request->category_id;
            $product->price = $request->price;

            if ($request->hasFile('image')) {
                $file = $request->file('image');

                $fileName = time() . '_' . $file->getClientOriginalName();

                $file->move(public_path('assets/img/products'), $fileName);

                $product->image = $fileName;
            }

            $product->save();

            return redirect()->route('admin.home.index')->with('success', 'Product created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Greška prilikom unosa: ' . $e->getMessage()]);
        }
    }

    public function destroy($id) {
        try {
            $product = Product::find($id);

            if(!$product){
                return redirect()->route('admin.home.index')->with('error', 'Product not found.');
            }

            $product->delete();
            return redirect()->route('admin.home.index')->with('success', 'Product deleted successfully.');
        } catch (\Exception ){
            return redirect()->route('admin.home.index')->with('error', 'Error deleting the product.');
        }
    }

    public function edit($id) {
        try {
            $product = Product::find($id);

            if(!$product){
                return redirect()->route('admin.home.index')->with('error', 'Product not found.');
            }

            $categories = Category::all();

            return view('admin.edit', compact('product', 'categories',));
        } catch (\Exception){
            return redirect()->route('admin.home.index')->with('error', 'Error editing product.');
        }
    }

    public  function  update($id, Request $request) {
        try {
            $product = Product::findOrFail($id);

            $product->name = $request->name;
            $product->category_id = $request->category_id;
            $product->price = $request->price;
            $product->description = $request->description;

            if ($request->hasFile('image')) {
                // 1. Opciono: Obriši staru sliku sa diska ako postoji
                $oldPath = public_path('assets/img/products/' . $product->image);
                if (File::exists($oldPath) && !empty($product->image)) {
                    File::delete($oldPath);
                }

                $file = $request->file('image');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('assets/img/products'), $fileName);

                $product->image = $fileName;
            }

            $product->save();

            return redirect()->route('admin.home.index')->with('success', 'Product modified successfully.');

        } catch (\Exception $e) {
            return redirect()->route('admin.home.index')->with('error', 'Error editing product: ' . $e->getMessage());
        }
    }
}
