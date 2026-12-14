@extends('admin.layout.master2')
@section('container2')
    <main class="main-wrapper">

        <a href="{{ route('order#List#Page') }}" class="btn btn-outline-primary">Back</a>

        <!-- DataTales Example -->
        <div class="row">
            <div class="card col-5 shadow-sm m-4 col">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-5">Name :</div>
                        <div class="col-7"> {{$order[0]->user_name}} </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Phone :</div>
                        <div class="col-7">
                           @if ($order[0]->user_phone != $paymentInfo->phone)
                               {{$order[0]->user_phone}}
                           @endif {{ $paymentInfo->phone}}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Addr :</div>
                        <div class="col-7">
                            {{$paymentInfo->address}}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Order Code :</div>
                        <div class="col-7" id="orderCode">{{$order[0]->order_code}}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Order Date :</div>
                        <div class="col-7">{{$order[0]->created_at ->format('j-F-Y , h:m')}}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Total Price :</div>
                        <div class="col-7">
                           {{$paymentInfo->total_amt}} mmk<br>
                            <small class=" text-danger ms-1">( Contain Delivery Charges )</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card col-5 shadow-sm m-4 col">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-5">Contact Phone :</div>
                        <div class="col-7">{{ $paymentInfo->phone}}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Payment Method :</div>
                        <div class="col-7">{{ $paymentInfo->payment_type}}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5">Purchase Date :</div>
                        <div class="col-7">{{ $paymentInfo->created_at->format('j-F-Y')}}</div>
                    </div>
                    <div class="row mb-3">
                        <img style="width: 150px" src="{{asset('payslip/'.$paymentInfo->payslip_image)}}" class=" img-thumbnail">
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <div class="d-flex justify-content-between">
                    <div class="">
                        <h6 class="m-0 font-weight-bold text-primary">Order Board</h6>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover shadow-sm " id="productTable">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th class="col-2 ps-5">Image</th>
                                <th>Product Name</th>
                                <th>Order Count</th>
                                <th>Available Stock</th>
                                <th>Product Price (each)</th>
                                <th>Total Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order as $item)
                                <tr>
                                    <input type="hidden" class="productId" value="{{$item->product_id}}">
                                    <input type="hidden" class="productOrderCount" value="{{$item->count}}">

                                    <td>
                                        <img src="{{asset('product/'.$item->product_photo)}}" class=" w-50 img-thumbnail">
                                    </td>
                                    <td>{{$item->product_name}}</td>
                                    <td>{{$item->count}}@if ($item->count > $item->product_stock )
                                       <span class="text-danger">(out of stock)</span>
                                    @endif </td>
                                    <td>{{$item->product_stock}}</td>
                                    <td>{{$item->product_price}} mmk</td>
                                    <td>{{$item->product_price * $item->count}} mmk</td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>

                </div>
            </div>
            <div class="card-footer d-flex justify-content-end">
                <div class="">
                    <input type="button" @if(!$status | $order[0]->status == 1 ) disabled @endif id="btn-order-confirm" class="btn btn-success rounded shadow-sm" value="Confirm">

                    <input type="button" id="btn-order-reject" class="btn btn-danger rounded shadow-sm" value="Reject">
                </div>
            </div>
        </div>
        @if ($order[0]->status == 1)
            <h3 class="text-center text-white bg-success p-2 mb-5" id="confiemd message">! Order Confirmed !</h3>
        @elseif ($order[0]->status == 0)
            <h3 class="text-center text-dark bg-warning  p-2 mb-5" id="confiemd message">! Order Panding !</h3>
             @elseif ($order[0]->status == 2)
            <h3 class="text-center text-white bg-danger  p-2 mb-5" id="confiemd message">! Order Rejected !</h3>
        @endif
    </main>
@endsection

@section('scriptSource')
    <script>
        $(document).ready(function(){
            $('#btn-order-confirm').click(function(){
                $data=[];
                $orderCode = $('#orderCode').text();

                $('#productTable tbody tr').each(function(index, row){
                    $productId = $(row).find('.productId').val();
                    $orderCount = $(row).find('.productOrderCount').val();
                    // console.log($productId,$orderCount);
                    $data.push({
                        'product_id' : $productId,
                        'order_count' : $orderCount,
                        'order_code' : $orderCode
                    })
                })

                $.ajax({
                    type : 'get',
                    data : Object.assign({},$data),
                    url : '/order/orderConfirm',
                    dataType : 'json',
                    success : function(res){
                        res.status == 'success' ? location.reload(): '';

                    }
                })

            })

            $('#btn-order-reject').click(function(){
                $orderCode = $('#orderCode').text();
                $data ={
                    'order_code' : $orderCode
                }
                $.ajax({
                    data : $data,
                    type : 'get',
                    url : '/order/orderReject',
                    dataType : 'json',
                    success : function(res){
                        res.status == 'success'? location.reload() : '' ;
                    }
                })
            })
        })
    </script>
@endsection
