<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductsController extends BaseController
{
    function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('categories')) {
            $query->whereIn('category_id', $request->categories);
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('name', 'LIKE', "%{$s}%");
        }

        // Sortiranje
        switch ($request->sort) {
            case 'price_asc': $query->orderBy('price', 'asc'); break;
            case 'price_desc': $query->orderBy('price', 'desc'); break;
            case 'name_asc': $query->orderBy('name', 'asc'); break;
            case 'name_desc': $query->orderBy('name', 'desc'); break;
            case 'default': $query->latest(); break;
        }

        $data["products"] = $query->get();
        $data["categories"] = Category::all();

        if ($request->ajax()) {
            $html = view('partials.products_list', compact('data'))->render();
            return response()->json(['html' => $html]);
        }

        return view('main.products', compact('data'));
    }
     function show($id)
    {
        $product = Product::find($id);
        $category = Category::find($product->category_id);
        $relatedProducts = Product::where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->take(4)
        ->get();
        return view('main.productPage', compact('product','category','relatedProducts'));
    }
}
