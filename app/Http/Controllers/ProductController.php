<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Department;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\Review;
use App\Models\VariationType;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request){
        $departments = Department::where('active', 1)->get();
        $parents = Category::whereNull('parent_id')
            ->withCount('children')
            ->where('active', 1)
            ->get();

        $keyword      = $request->query('keyword');
        $categorySlug = $request->query('category');
        $parentSlug   = $request->query('parent');   // ← NEW
        $option       = $request->query('option');
        $price = $request->query('price');
        

        // If a parent slug is given, collect its ID + all its children IDs
        $parentCategoryIds = collect();
        if ($parentSlug) {
            $parentCat = Category::where('id', $parentSlug)
                ->whereNull('parent_id')
                ->with('children')
                ->first();

            if ($parentCat) {
                $parentCategoryIds = $parentCat->children->pluck('id')
                    ->push($parentCat->id);
            }
        }

        $products = Product::query()
            ->with([
                'category',
                'variations',
                'media',
                'variationTypes.options',
            ])
            ->withAvg(['reviews as average_rating' => function ($q) {
                $q->where('status', 1);
            }], 'rating')

            // Filter by PARENT category (Headsets, watch, glasses...)
            ->when($parentCategoryIds->isNotEmpty(), function ($query) use ($parentCategoryIds) {
                $query->whereIn('category_id', $parentCategoryIds);
            })

            // Filter by specific child category slug
            ->when($categorySlug, function ($query, $categorySlug) {
                $query->whereHas('category', function ($q) use ($categorySlug) {
                    $q->where('slug', $categorySlug);
                });
            })

            // Filter by keyword
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('title', 'LIKE', "%{$keyword}%")
                    ->orWhere('description', 'LIKE', "%{$keyword}%")
                    ->orWhereHas('category', function ($q2) use ($keyword) {
                        $q2->where('name', 'LIKE', "%{$keyword}%")
                            ->orWhere('description', 'LIKE', "%{$keyword}%");
                    });
                });
            })

            // Filter by variation option
            ->when($option, function ($query, $option) {
                $query->whereHas('variations', function ($q) use ($option) {
                    $q->whereJsonContains('variation_type_option_ids', (int) $option);
                });
            })

            ->when($price !== null, function ($query) use ($price) {
                $query->where(function ($q) use ($price) {
                    $q->where('price', '<=', (float) $price)
                    ->orWhere('offer_price', '<=', (float) $price);
                });
            })
            ->latest()
            ->paginate(9);

        $banners = Banner::get();

        $variationTypes = VariationType::with('options')
            ->whereIn('product_id', $products->pluck('id'))
            ->get();

        $selectedType = null;
        if ($variationTypes->isNotEmpty()) {
            $selectedType = request('type')
                ? $variationTypes->firstWhere('id', request('type'))
                : $variationTypes->first();
        }

        $options = $selectedType ? $selectedType->options->map(function($option) {
    $option->products_count = Product::whereHas('variations', function($q) use ($option) {
        $q->whereJsonContains('variation_type_option_ids', (int) $option->id);
    })->count();
    return $option;
}) : collect();

        $maxProductPrice = Product::max('price') ?? 500;


        $productsJson = $products->map(function($product) {
    return [
        'id'            => $product->id,
        'price'         => $product->price,
        'offer_price'   => $product->offer_price,
        'default_image' => $product->getFirstMediaUrl('images', 'small'),
        'variations'    => $product->variations->map(fn($v) => [
            'option_ids' => $v->variation_type_option_ids,
            'price'      => $v->price,
        ]),
        'options' => $product->options->map(fn($o) => [
            'id'    => $o->id,
            'name'  => $o->name,
            'image' => $o->getFirstMediaUrl('images', 'small'),
        ]),
    ];
})->values();

return view('frontend.pages.shop', compact(
    'departments', 'parents', 'products', 'banners',
    'variationTypes', 'selectedType', 'options',
    'maxProductPrice', 'productsJson' // ← add this
));
    }

    public function showProduct(string $slug){
        $departments = Department::where('active', 1)
            ->get();
        $parents = Category::whereNull('parent_id') // ONLY parents
            ->withCount('children') // count children (e.g. Sony Headsets)
            ->where('active', 1)
            ->get();
        $product = Product::with(['category','variationTypes.options','variations','media','options.media','reviews'])
        ->where('slug', $slug)->where('status', 'published')->firstOrFail();
        
        $reviews = Review::where('product_id', $product->id)->where('status', 1)->paginate(10);
        
        $averageRating = (float) ($product->reviews()
        ->where('status', 1)
        ->avg('rating') ?? 0);

        $variationTypes = $product->variationTypes;

        $selectedType = request('type')
            ? $variationTypes->firstWhere('id', request('type'))
            : $variationTypes->first();

        $options = $selectedType?->options ?? collect();

        $currentOptionId = request('option');
        $matchedVariation = $product->getMatchedVariation($currentOptionId);
        $initialPrice = $product->finalPrice();

        $latestproducts = Product::with(['category'])
        ->withAvg(['reviews as average_rating' => function ($q) {
            $q->where('status', 1);
        }], 'rating')
        ->where('id', '!=', $product->id)
        ->latest()
        ->take(4)
        ->get()
        ->unique('id')
        ->take(2)
        ->values();

        return view('frontend.pages.product-detail', compact('departments',
            'parents',
            'product',
            'latestproducts',
            'reviews',
            'averageRating',
            'initialPrice',
            'variationTypes',
            'selectedType',
            'options',
            'currentOptionId',
            'matchedVariation'
            ));
    }
}

