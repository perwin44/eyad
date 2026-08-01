<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Department;
use App\Models\Review;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $reviews = Review::where('user_id', $userId)->latest()->paginate(25);
        $departments = Department::where('active', 1)
            ->get();
        $parents = Category::whereNull('parent_id') // ONLY parents
            ->withCount('children') // count children (e.g. Sony Headsets)
            ->where('active', 1)
            ->get();
        return view('frontend.dashboard.review.index', compact('reviews','departments','parents'));
    }
    public function create(Request $request)
    {

        $request->validate([
            'rating' => ['required','integer','min:1','max:5'],
            'review' => ['required','string', 'max:200'],
            
        ]);

        $checkReviewExist = Review::where(['product_id' => $request->product_id, 'user_id' => Auth::user()->id])->first();
        if($checkReviewExist){
            NotificationService::ERROR('You already added a review for this product!');
            return redirect()->back();
        }


        $productReview = new Review();
        $productReview->product_id = $request->product_id;
        $productReview->user_id = Auth::user()->id;
        $productReview->rating = $request->rating;
        $productReview->review = $request->review;
        $productReview->name = $request->name;
        $productReview->email = $request->email;
        $productReview->status = 0;

        $productReview->save();

        NotificationService::REVIEW();

        return redirect()->back();

    } 
}
