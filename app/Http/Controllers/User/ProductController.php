<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\actionlog;
use App\Models\cart;
use App\Models\comment;
use App\Models\order;
use App\Models\payment;
use App\Models\PaymentHistory;
use App\Models\product;
use App\Models\rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Number;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    //detail page
    public function detailPage($id,$ctId){

        $product = product::select('products.id','products.name','products.price','products.stock','products.photo','products.description','products.category_id','categories.name as category_name')
                    ->leftJoin('categories','products.category_id','=','categories.id')
                    ->where('products.id',$id)
                    ->first();

        $productList = product::select('products.id','products.name','products.price','products.photo','products.description','products.category_id','categories.name as category_name')
                    ->leftJoin('categories','products.category_id','=','categories.id')
                    ->where('categories.id',$ctId)
                    ->paginate('4');

        $comment = comment::select('users.name as user_name', 'users.profile as user_image', 'users.nickname as nickname', 'comments.*')
                            ->leftJoin('users','comments.users_id','users.id')
                            ->where('comments.products_id',$id)
                            ->orderBy('comments.created_at','desc')
                            ->get();

        //show rating star start
        $rating = rating::where('products_id',$id)->get();
        $count = 0;
        $countUser = $rating->count();
        // dd($countUser);
        foreach($rating as $item){
            $count = $item->count + $count;
        }
        if($countUser == 0){
            $netRating = '--';
        }elseif($countUser > 0){
            $netRating = $count / $countUser;
            $netRating = number_format($netRating,1,'.');
        }
        //show rating end...

        //show rating auth user start
        $userRating = rating::where('products_id',$id)->where('users_id',Auth::user()->id)->first();
        if(!$userRating){  // null ဖြစ်နေတဲ့ data ကိုယူတာမလို့ optional sign ကိုသုံးလိုကတယ်
            $UserRating = 0;
        }else{
            $UserRating = (int) $userRating->count;
        }
        //show rating auth user end

        //action log
        $this->actionLog(Auth::user()->id, $id, 'seen');

        $view = actionlog::where('products_id', $id)->where('action','seen')->get();
        $view = count($view);

        return view('user.home.detail',compact('product','productList','comment','netRating','UserRating','view'));
    }

    //add to cart
    public function addToCartProcess(Request $request){
        cart::create([
            'users_id' => $request->userId,
            'products_id' => $request->productId,
            'qty' => $request -> count
        ]);

        $this->actionLog(Auth::user()->id, $request->productId, 'addToCart');

        Alert::success('Success Title', 'successful add to cart');
        return to_route('userHome');

    }

    //cart page
    public function cartPage(){
        $cart = cart::select('carts.id as cart_id', 'products.id as product_id','products.photo', 'products.name', 'products.price','carts.qty')
            ->leftJoin('products','carts.products_id','products.id')
            ->where('carts.users_id',Auth::user()->id)
            ->get();

        $total = 0;
        foreach ($cart as $item){
            $total += $item->price * $item->qty;
        };

        return view('user.home.cart',compact('cart','total'));
    }

    //cart delete
    public function cartDelete(Request $request){
        // logger($request->cartId);

        cart::where('id',$request->cartId)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'cart delete is successful'
        ], 200);
    }

    //api call
    public function productsApi(){
        $carts = cart::get();

        return response()->json($carts, 200);
    }

    //temporary cart (save to session)
    public function tempCart(Request $request){

        $cartArray = [];
        foreach($request->all() as $item){
            array_push($cartArray,[
                'users_id' => $item['user_id'],
                'procucts_id' => $item['product_id'],
                'status' => 0,
                'order_code' => $item['code'],
                'count' => $item['qty'],
                'total_amount' => $item['total_amt']
        ]);
        }
        Session::put('tempCart',$cartArray);

        // logger($cartArray);
        return response()->json([
            'status' => 'success'
        ], 200);
    }

    //payment Page
    public function paymentProcessPage(){
        // dd(Session::get('tempCart'));
        $payment = payment::orderBy('account_type','asc')->get();
        $cart = Session::get('tempCart');

        return view('user.home.payment',compact('payment','cart'));

    }

    //payment process
    public function paymentProcess(Request $request){
        // dd($request->all());
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'paymentType' => 'required',
            'payslipImage' => 'required'
        ]);

        $orderHistory = [
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'payment_type' => $request->paymentType,
            'order_code' => $request->orderCode,
            'total_amt' => $request->totalAmount
        ];
        if($request->hasfile('payslipImage')){
            $payslipImg = uniqid().$request->file('payslipImage')->getClientOriginalName();
            $request->file('payslipImage')->move(public_path().'/payslip/',$payslipImg);
            $orderHistory['payslip_image'] = $payslipImg;
        };

        PaymentHistory::create($orderHistory);

        $productOrder = Session::get('tempCart');
        // dd($productOrder);

        //order process and order confirm situation
        foreach($productOrder as $item){
            order::create([
                'products_id' => $item['procucts_id'],
                'users_id' => $item['users_id'],
                'status' => $item['status'],
                'order_code' => $item['order_code'],
                'count' => $item['count'],
            ]);

            //delete data from cart after order confirm
            cart::where('users_id',$item['users_id'])->where('products_id',$item['procucts_id'])->delete();
        }

        // Alert::success('Success Title', 'Now, your order is processing');
        return to_route('order#Page');
    }

    public function orderPage(){
        $order = order::where('users_id',Auth::user()->id)
                        ->groupBy('order_code')
                        ->orderBy('created_at')
                        ->get();

        return view('user.home.orderedPage',compact('order'));
    }

    //action log
    private function actionLog($userId, $productId, $action){
        actionlog::create([
            'users_id' => $userId,
            'products_id' => $productId,
            'action' => $action
        ]);
    }
}



