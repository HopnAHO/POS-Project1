<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\category;
use App\Models\contact;
use App\Models\order;
use App\Models\product;
use App\Models\User;
use RealRashid\SweetAlert\Facades\Alert;
// use Illuminate\Http\Request;

class AdminController extends Controller
{
     //redirect to home page
    public function adminHome(){

        $admin = User::where('role','admin')->count();
        $user = User::where('role','user')->count();

        $newContact = contact::where('status','unseen')->count();

        $lowItem = product::where('stock','<=',3)->count();
        $category = category::count();
        $product= product::count();
        $order = order::select('orders.*','payment_histories.total_amt')
                        ->leftJoin('payment_histories','payment_histories.order_code','orders.order_code')
                        ->groupBy('order_code')
                        ->orderBy('created_at','desc')
                        ->paginate('5');
        $newOrder = $order->where('status',0)->count();



        // dd($order->toarray());

        return view('admin.home.list',compact('admin','user','newContact','lowItem','category','product','newOrder','order'));
    }


}
