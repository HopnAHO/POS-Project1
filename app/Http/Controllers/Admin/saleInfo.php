<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\order;
use App\Models\PaymentHistory;
use Illuminate\Http\Request;

class saleInfo extends Controller
{
    public function saleInfo(){

        $saleInfo = order::where('status',1)
                            ->groupBy('order_code')
                            ->when(request('searchkey'),function($query){
                                $query->where('order_code','like','%'.request('searchkey').'%');
                            })
                            ->orderBy('updated_at','desc')
                            ->get();
        // dd($saleInfo->toarray());
        return view('admin.sale.info',compact('saleInfo'));
    }

    public function saleDetail($orderCode){
        // dd($orderCode);
        $saleDetail = order::select('orders.count','products.price', 'products.name','products.photo')
                            ->leftJoin('products','products.id','orders.products_id')
                            ->where('order_code',$orderCode)
                            ->get();

        $totalAmt = PaymentHistory::where('order_code',$orderCode)->first();

        return view('admin.sale.detail',compact('saleDetail','totalAmt'));
    }
}
