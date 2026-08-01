<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Card;
use App\Models\Carousal;
use App\Models\Category;
use App\Models\Department;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    function index(){
        $departments = Department::with([]) // add relations if needed
            ->where('active', 1)
            ->get();
        $parents = Category::whereNull('parent_id')
            ->with(['children']) // preload
            ->withCount('children')
            ->where('active', 1)
            ->get();
        $carousals = Carousal::with('media')
            ->where('status', 1)
            ->orderBy('serial', 'asc')
            ->get();

        $banners = Banner::with('media')->get();

        $cards = Card::with('media')->get();

        
        $averageRating = Review::where('status', 1)->avg('rating') ?? 0;

        $products = Product::query()
            ->with([
                'category',
                'variations',
                'media',
                'variationTypes.options',                 // for direct $this->options calls
            ])
            ->latest()
            ->paginate(9);

        return view('frontend.home.index',compact(
            'departments',
            'parents',
            'carousals',
            'banners',
            'cards',
            'averageRating',
            'products'
            ));
    }
}
