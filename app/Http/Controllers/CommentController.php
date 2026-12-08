<?php

namespace App\Http\Controllers;

use App\Models\actionlog;
use App\Models\comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    //customer comment
    public function commentProcess(Request $request){

        // dd($request->toarray());
        $validate = [
            'comment' => 'required|max:200'
        ];
        $errorMessage = [
            'comment' => 'You have to comment Something!'
        ];
        $request->validate($validate,$errorMessage);

        $userId = Auth::user()->id;
        // dd($userId);

        comment::create([
            'users_id' => $userId,
            'products_id' => $request->productId,
            'message' => $request->comment,
        ]);

        //action log
        actionlog::create([
            'users_id' => $userId,
            'products_id' => $request->productId,
            'action' => 'comment'
        ]);

        return back();
    }
}
