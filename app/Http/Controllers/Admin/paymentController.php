<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\payment;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class paymentController extends Controller
{
    //direct to page
    public function paymentPage(){
        $payment = payment::orderBy('created_at','desc')->paginate('5');
        return view('admin.payment.paymentMethod',compact('payment'));


    }

    //payment process
    public function paymentProcess(Request $request){
        $this->checkValidatePayment($request);

        payment::create([
            'account_number' => $request->accNumber,
            'account_name' => $request->accName,
            'account_type' => $request->accType,
        ]);

        Alert::success('Success Title', 'Success Message');

        return back();
    }

    //check validate payment
    private function checkValidatePayment($request){
        $request->validate([
            'accNumber' => 'required|max:16',
            'accName' => 'required',
            'accType' => 'required'
        ]);
    }



}
