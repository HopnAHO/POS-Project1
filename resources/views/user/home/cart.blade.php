@extends('user.layouts.master')
@section('content')
    <!-- Cart Page Start -->
    <div class="container-fluid py-5 mt-5">
        <div class="container py-5">
            <div class="table-responsive">
                <table class="table" id="productTable">
                    <thead>
                        <tr>
                            <th scope="col">Products</th>
                            <th scope="col">Name</th>
                            <th scope="col">Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Total</th>
                            <th scope="col">Handle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <input type="hidden" id="userId" value="{{ Auth::user()->id }}">
                        @foreach ($cart as $item)
                            <tr>
                                <th scope="row">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('product/' . $item->photo) }}"
                                            class="img-fluid me-5 rounded-circle" style="width: 80px; height: 80px;"
                                            alt="">
                                    </div>
                                </th>
                                <td>
                                    <p class="mb-0 mt-4">{{ $item->name}}</p>
                                </td>
                                <td>
                                    <p class="mb-0 mt-4 price">{{ $item->price}} mmk</p>
                                </td>
                                <td>
                                    <div class="input-group quantity mt-4" style="width: 100px;">
                                        <div class="input-group-btn">
                                            <button class="btn btn-sm btn-minus rounded-circle bg-light border">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </div>
                                        <input type="text" class="form-control qty form-control-sm text-center border-0"
                                            value="{{ $item->qty }}">
                                        <div class="input-group-btn">
                                            <button class="btn btn-sm btn-plus rounded-circle bg-light border">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="mb-0 mt-4 total">{{ $item->price * $item->qty}} mmk</p>
                                </td>
                                <td>
                                    <input type="hidden" class="cartId" value="{{$item->cart_id}}">
                                    <input type="hidden" class="productId" value="{{$item->product_id}}">
                                    <button class="btn btn-md rounded-circle bg-light border mt-4 btn-remove">
                                        <i class="fa fa-times text-danger"></i>
                                    </button>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            <div class="row g-4 justify-content-end">
                <div class="col-8"></div>
                <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                    <div class="bg-light rounded">
                        <div class="p-4">
                            <h1 class="display-6 mb-4">Cart <span class="fw-normal">Total</span></h1>
                            <div class="d-flex justify-content-between mb-4">
                                <h5 class="mb-0 me-4">Subtotal:</h5>
                                <p class="mb-0" id="subtotal">{{ $total }} mmk</p>
                            </div>
                            <div class="d-flex justify-content-between">
                                <h5 class="mb-0 me-4">Delivery </h5>
                                <div class="">
                                    <p class="mb-0"> 5000 mmk </p>
                                </div>
                            </div>
                        </div>
                        <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">
                            <h5 class="mb-0 ps-4 me-4">Total</h5>
                            <p class="mb-0 pe-4 " id="finalTotal"> {{ $total + 5000 }} mmk</p>
                        </div>
                        <button id="btn-checkout" @if(count($cart) == 0) disabled @endif
                            class="btn border-secondary rounded-pill px-4 py-3 text-primary text-uppercase mb-4 ms-4"
                            type="button">Proceed Checkout</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Cart Page End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary border-3 border-primary rounded-circle back-to-top"><i
            class="fa fa-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
@endsection

@section('jq-section')
<script>

    $(document).ready(function(){

        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        });

        // plus btn
        $('.btn-plus').click(function(){
            $parentElement = $(this).parents('tr');

            $price = $parentElement.find('.price').text().replace('mmk','');
            $qty = $parentElement.find('.qty').val();
            $totalAmount = $price * $qty
            $parentElement.find('.total').text($totalAmount + 'mmk')
            finalTotalProcess();

        })
        // minus btn
        $('.btn-minus').click(function(){
            $parentElement = $(this).parents('tr');

            $price = $parentElement.find('.price').text().replace('mmk','');
            $qty = $parentElement.find('.qty').val();
            $totalAmount = $price * $qty
            $parentElement.find('.total').text($totalAmount + 'mmk')
            finalTotalProcess();

        })
        //final process
        function finalTotalProcess(){
            $total = 0;

            $('#productTable tbody tr').each(function(index, item){

                $total +=  Number($(item).find('.total').text().replace('mmk',''));
            })
            $('#subtotal').text(` ${$total} mmk `);
            $('#finalTotal').text(` ${$total+5000} mmk `);
        }

        //remove btn
        $('.btn-remove').click(function(){
            $parentElement = $(this).parents('tr');
            $carts = $parentElement.find('.cartId').val();

            $data = {
                'cartId' : $carts //ပုံမှန် form ကနေ data တွေကိုသယ်သွားတဲ့အခါ name ကနေတန်ဖိုးတွေကိုသယ်သွားသလိုပဲ $carts မှာပါလာတဲ့တန်ဖိုးကို 'carts' နဲ့သယ်သွားမယ်။
            };

            $.ajax({
                type : 'get',
                url : '/product/cart/delete',
                data :$data,
                dataType: 'json',
                success : function(response){
                    // console.log(response);
                    response.status == 'success' ? location.reload() : '';
                },
                error: function (e) {
                    console.error(e.status, e.responseText);
                    alert('Remove မအောင်မြင်ပါ (' + e.status + ')');
                }
            })
        })

        //btn checkout
        $('#btn-checkout').click(function(){
            const $btn = $(this).prop('disabled', true); // နှစ်ခါနှိပ်တာ ကာကွယ်
            $orderList = ([]);
            $orderCode = "OD-POS-"+ Date.now(); //script random code ဆိုပြီးရှာလည်းရတယ်။
            $userId = $('#userId').val();
            $totalamt = $('#finalTotal').text().replace('mmk','') * 1;

            $('#productTable tbody tr').each(function(index,row){

                $productId = $(row).find('.productId').val();
                $qty = $(row).find('.qty').val();

                $orderList.push({
                    'user_id' : $userId,
                    'product_id' : $productId,
                    'qty' : $qty,
                    'code' : $orderCode,
                    'total_amt' : $totalamt
                })
                })

            $.ajax({
                    type : 'POST',
                    data : Object.assign({},$orderList) , //orderlist က ARRAY type ဖြစ်နေတာမို့ object ဖြစ်အောင်အရင် ပြောင်းရတယ်
                    url : '/product/temp/cart',
                    dataType : 'json',
                    success : function(response){
                        if(response.status == 'success'){
                            location.href = '/product/paymentPage';
                        }else {
                            $btn.prop('disabled', false);
                            alert('Checkout မအောင်မြင်ပါ');
                        }
                    },
                    error: function (e) {
                        $btn.prop('disabled', false);
                        console.error(e.status, e.responseText);
                        alert('Server error (' + e.status + ')');
                    }
                    })
                    // console.log('success...');
            })
    })

</script>

@endsection
