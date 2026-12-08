<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialoginController extends Controller
{
    //google login |github login
    public function redirect($provider){

        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider){
        $socialuser = Socialite::driver($provider)->user();
        // dd($user);

         $user = User::updateOrCreate([  //<-ဒါဟာအရေးကြီးတယ်
        'provider-id' => $socialuser->id,
    ], [
        'name' => $socialuser->name,
        'nickname'=>$socialuser->nickname,
        'email' => $socialuser->email,
        'provider' => $provider, //google|github
        'provider-token' => $socialuser->token,
        'role'=> 'user',

    ]);

    Auth::login($user);

    return to_route('userHome');
    }
}
