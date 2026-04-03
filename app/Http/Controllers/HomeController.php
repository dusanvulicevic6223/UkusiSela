<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends BaseController
{
    function index()
    {

        $data['newArrivals'] = Product::orderBy('created_at', 'asc')->take(4)->get();

        $data['RecommendedProducts'] = Product::all()->take(4);

        $data['Honey'] = Product::where('category_id', 1)->take(4)->get();

        return view('main.home',compact('data'));
    }
}
