<?php

namespace App\Http\Controllers;

use App\Models\order;
use App\Models\PaymentHistory;
use App\Models\product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function orderListPage(){

        $order = order::select('orders.users_id','orders.products_id','orders.order_code','orders.created_at','orders.status','users.name as user_name')
                        ->leftJoin('users','orders.users_id','users.id')
                        ->when(request('searchKey'),function($query){
                            $query->whereAny(['orders.order_code','users.name'],'like','%'.request('searchKey').'%');
                        })
                        ->orderBy('orders.created_at','desc')
                        ->groupBy('orders.order_code')
                        ->get();

        return view('admin.order.order',compact('order'));
    }

    Public function orderDetail($orderCode){

        $order = order::select('orders.order_code','orders.created_at','orders.count','orders.status',
                                'users.name as user_name','users.phone as user_phone','users.address as user_address','users.email as user_email',
                                'products.id as product_id','products.name as product_name','products.stock as product_stock', 'products.price as product_price','products.photo as product_photo',)
                        ->where('orders.order_code',$orderCode)
                        ->leftJoin('users','users.id','orders.users_id')
                        ->leftJoin('products','products.id','orders.products_id')
                        ->orderBy('orders.created_at','desc')
                        ->get();

        // dd($order->toarray());

        $paymentInfo = PaymentHistory::where('order_code',$orderCode)->first();

        $confirmStatus = [];
        $status = true;

        foreach($order as $item){
            array_push($confirmStatus, $item->product_stock < $item->count ? false : true);
        }

        foreach($confirmStatus as $item){
            if($item == false){
                $status = false ; break;
            }
        }
        // dd($status);

        return view('admin.order.orderDetail',compact('order','paymentInfo','status'));
    }

    //chage status
    public function changeStatus(Request $request){
        //logger($request);
        order::where('order_code', $request['order_code'])->update([
            'status' => $request['change_status']
        ]);

        return response()->json([
            'status' => 'success'
        ],200);

    }

    //order confirm
    public function orderConfirm(Request $request){
        // logger($request->all());

        //change status(order status)
         order::where('order_code', $request[0]['order_code'])->update([
            'status' => 1
        ]);

        //reduce stock from customer order
        foreach($request->all() as $item){
            // logger($item);
            product::where('id', $item['product_id'])->decrement('stock', $item['order_count']);
        }

        return response()->json([
            'status' => 'success'
        ],200);
    }

    //order reject
    public function orderReject(Request $request){
        // logger($request->all());
         order::where('order_code', $request['order_code'])->update([
            'status' => 2
        ]);

        return response()->json([
            'status' => 'success'
        ],200);
    }
}
