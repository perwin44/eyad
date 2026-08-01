<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\PasswordUpdateRequest;
use App\Http\Requests\Frontend\ProfileUpdateRequest;
use App\Models\Category;
use App\Models\Department;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    function  index()
    {
        $user = Auth::user();
        $departments = Department::where('active', 1)
            ->get();
        $parents = Category::whereNull('parent_id') // ONLY parents
            ->withCount('children') // count children (e.g. Sony Headsets)
            ->where('active', 1)
            ->get();
        return view('frontend.dashboard.profile.index', compact('user','departments','parents'));
    }

    function update(ProfileUpdateRequest $request) : RedirectResponse
    {

        $user = Auth::user();
        if ($request->hasFile('avatar')) {
            $user->clearMediaCollection('avatar'); // optional if using singleFile
            $user->addMediaFromRequest('avatar')
                ->toMediaCollection('avatar');
        }
        $user->name = $request->name;
        $user->email = $request->email;
        $user->country = $request->country;
        $user->city = $request->city;
        $user->address = $request->address;
        $user->save();

        NotificationService::UPDATED();

        return redirect()->back();

    }


    function updatePassword(PasswordUpdateRequest $request) : RedirectResponse{
        $user = Auth::user();
        $user->password = bcrypt($request->password);
        $user->save();

        NotificationService::UPDATED();

        return redirect()->back();
    }

}
