<?php

namespace App\Http\Controllers;

use App\Models\rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class RatingController extends Controller
{
    public function ratingProcess(Request $request){
        rating::updateOrCreate([
            'users_id' => Auth::user()->id,
            'products_id' => $request->productId,
        ],[
            'count' => $request->rating
        ]);

        Alert::success('Success Message', 'Thanks for your rating');
        return back();

        //action log
        actionlog::create([
            'users_id' => Auth::user()->id,
            'products_id' => $request->productId,
            'action' => 'rating'
        ]);

    }
}
