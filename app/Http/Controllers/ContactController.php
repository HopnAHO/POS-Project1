<?php

namespace App\Http\Controllers;

use App\Models\contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class ContactController extends Controller
{
    //contact to admin
    public function toAdmin(Request $request){
        return view('user.home.contact');
    }

    public function  contactProcess(Request $request){
        $id = Auth::user()->id;
        $request->validate([
            'title'=>'required',
            'contact' => 'required|max:200'
        ]);

        contact::create([
            'users_id' => $id,
            'title' => $request->title,
            'message' => $request->contact,
            'status' => 'unseen',
        ]);

         Alert::success('Success Message','Already send message to admin successful');

        return to_route('userHome');
    }

    public function contactPage(){

        $contact = contact::select('contacts.*', 'users.name as user_name','users.nickname as user_nickname')
                            ->leftJoin('users','users.id','contacts.users_id')
                            ->when(request('searchkey'),function($query){
                                $query->whereAny(['users.name','contacts.created_at','users.nickname'],'like','%'.request('searchkey').'%');})
                            ->orderBY('contacts.created_at','desc')
                            ->get();

        contact::where('status','unseen')->update([
            'status' => 'seen',
        ]);

        return view('admin.home.contactPage',compact('contact'));

    }
}
