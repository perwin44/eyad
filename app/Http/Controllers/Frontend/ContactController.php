<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Department;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function contact()
    {
        $departments = Department::where('active', 1)
            ->get();
        $parents = Category::whereNull('parent_id') // ONLY parents
            ->withCount('children') // count children (e.g. Sony Headsets)
            ->where('active', 1)
            ->get();

        return view('frontend.pages.contact',compact('departments','parents'));
    }
}
