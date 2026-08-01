<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Department;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;


class DashboardController extends Controller
{
    function index() {
        $departments = Department::where('active', 1)
            ->get();
        $parents = Category::whereNull('parent_id') // ONLY parents
            ->withCount('children') // count children (e.g. Sony Headsets)
            ->where('active', 1)
            ->get();
        $reviewCounts = Review::where('user_id', Auth::user()->id)->count();
        $purchaseCount = Order::where('user_id', auth()->id())->count();
        $totalSpent  = Order::where('user_id', auth()->id())->sum('amount');
        $totalItems = Order::where('user_id', auth()->id())->count();
    return view('frontend.dashboard.index',compact('departments','parents','reviewCounts','purchaseCount','totalSpent','totalItems'));
    }
}
