<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with(['variants', 'images', 'category'])
            ->active()
            ->featured()
            ->take(8)
            ->get();

        $categories = Category::active()
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $banners = Banner::where('is_active', true)
            ->where('location', 'home_hero')
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('home', compact('featuredProducts', 'categories', 'banners'));
    }
}
