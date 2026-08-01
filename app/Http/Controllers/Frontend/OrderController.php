<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Department;
use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class OrderController extends Controller
{
    function index() : View
    {
        $departments = Department::where('active', 1)
            ->get();
        $parents = Category::whereNull('parent_id') // ONLY parents
            ->withCount('children') // count children (e.g. Sony Headsets)
            ->where('active', 1)
            ->get();
        $purchases = Order::where('user_id', auth()->id())->paginate(25);
        return view('frontend.dashboard.order.index', compact('purchases','departments','parents'));     
    }

    function show(string $id) : View
    {
        $departments = Department::where('active', 1)
            ->get();
        $parents = Category::whereNull('parent_id') // ONLY parents
            ->withCount('children') // count children (e.g. Sony Headsets)
            ->where('active', 1)
            ->get();
        $purchaseItem = Order::with([
            'user',
            'transaction',
            'orderProducts.productVariations'
        ])->findOrFail($id);
        return view('frontend.dashboard.order.show', compact('purchaseItem','departments','parents'));
    }

    function transactions() : View
    {
        $departments = Department::where('active', 1)
            ->get();
        $parents = Category::whereNull('parent_id') // ONLY parents
            ->withCount('children') // count children (e.g. Sony Headsets)
            ->where('active', 1)
            ->get();
        $transactions = Transaction::whereHas('order', function($query) {
                $query->where('user_id', auth()->id());
                })->latest()->paginate(25);
        return view('frontend.dashboard.order.transaction', compact('transactions','departments','parents'));
    }
}
