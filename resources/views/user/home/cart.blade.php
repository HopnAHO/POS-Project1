@extends('user.layouts.master');
@section('content')
    {{-- <!-- Navbar start -->
    <div class="container-fluid fixed-top">

        <div class="container px-0">
            <nav class="navbar navbar-light bg-white navbar-expand-xl">
                <a href="index.html" class="navbar-brand">
                    <h1 class="text-primary display-6">Fruitables</h1>
                </a>
                <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars text-primary"></span>
                </button>
                <div class="collapse navbar-collapse bg-white" id="navbarCollapse">
                    <div class="navbar-nav mx-auto">
                        <a href="" class="nav-item nav-link ">Shop</a>
                        <a href="" class="nav-item nav-link">Cart</a>
                        <a href="#" class="nav-item nav-link">Contact</a>

                    </div>
                    <div class="d-flex m-3 me-0">

                        <a href="{{route('cart#Page')}}" class="position-relative me-4 my-auto">
                            <i class="fa fa-shopping-bag fa-2x"></i>
                        </a>
                        <a href="{{route('order#Page')}}" class="position-relative me-4 my-auto">
                            <i class="fa-solid fa-list-check fa-2x"></i>
                        </a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle my-auto mt-2" data-bs-toggle="dropdown">
                                <img src=" " style="width: 50px" class="img-profile  rounded-circle" alt="">
                                <span></span>
                            </a>
                            <div class="dropdown-menu m-0 bg-secondary rounded-0">
                                <a href="#" class="dropdown-item my-2">Edit Profile</a>
                                <a href="#" class="dropdown-item my-2">Change Password</a>
                                <a href="#" class="dropdown-item my-2">
                                    <form action="" method="post">

                                        <input type="submit" value="Logout"
                                            class="btn btn-outline-success rounded w-100 mb-3">
                                    </form>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End --> --}}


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

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5">
        <div class="container py-5">
            <div class="pb-4 mb-4" style="border-bottom: 1px solid rgba(226, 175, 24, 0.5) ;">
                <div class="row g-4">
                    <div class="col-lg-3">
                        <a href="#">
                            <h1 class="text-primary mb-0">Fruitables</h1>
                            <p class="text-secondary mb-0">Fresh products</p>
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <div class="position-relative mx-auto">
                            <input class="form-control border-0 w-100 py-3 px-4 rounded-pill" type="number"
                                placeholder="Your Email">
                            <button type="submit"
                                class="btn btn-primary border-0 border-secondary py-3 px-4 position-absolute rounded-pill text-white"
                                style="top: 0; right: 0;">Subscribe Now</button>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="d-flex justify-content-end pt-3">
                            <a class="btn  btn-outline-secondary me-2 btn-md-square rounded-circle" href=""><i
                                    class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-secondary me-2 btn-md-square rounded-circle" href=""><i
                                    class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-secondary me-2 btn-md-square rounded-circle" href=""><i
                                    class="fab fa-youtube"></i></a>
                            <a class="btn btn-outline-secondary btn-md-square rounded-circle" href=""><i
                                    class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-item">
                        <h4 class="text-light mb-3">Why People Like us!</h4>
                        <p class="mb-4">typesetting, remaining essentially unchanged. It was
                            popularised in the 1960s with the like Aldus PageMaker including of Lorem Ipsum.</p>
                        <a href="" class="btn border-secondary py-2 px-4 rounded-pill text-primary">Read More</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex flex-column text-start footer-item">
                        <h4 class="text-light mb-3">Shop Info</h4>
                        <a class="btn-link" href="">About Us</a>
                        <a class="btn-link" href="">Contact Us</a>
                        <a class="btn-link" href="">Privacy Policy</a>
                        <a class="btn-link" href="">Terms & Condition</a>
                        <a class="btn-link" href="">Return Policy</a>
                        <a class="btn-link" href="">FAQs & Help</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex flex-column text-start footer-item">
                        <h4 class="text-light mb-3">Account</h4>
                        <a class="btn-link" href="">My Account</a>
                        <a class="btn-link" href="">Shop details</a>
                        <a class="btn-link" href="">Shopping Cart</a>
                        <a class="btn-link" href="">Wishlist</a>
                        <a class="btn-link" href="">Order History</a>
                        <a class="btn-link" href="">International Orders</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-item">
                        <h4 class="text-light mb-3">Contact</h4>
                        <p>Address: 1429 Netus Rd, NY 48247</p>
                        <p>Email: Example@gmail.com</p>
                        <p>Phone: +0123 4567 8910</p>
                        <p>Payment Accepted</p>
                        <img src="img/payment.png" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid copyright bg-dark py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <span class="text-light"><a href="#"><i class="fas fa-copyright text-light me-2"></i>Your Site
                            Name</a>, All right reserved.</span>
                </div>
                <div class="col-md-6 my-auto text-center text-md-end text-white">
                    <!--/*** This template is free as long as you keep the below author’s credit link/attribution link/backlink. ***/-->
                    <!--/*** If you'd like to use the template without the below author’s credit link/attribution link/backlink, ***/-->
                    <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
                    Designed By <a class="border-bottom" href="https://htmlcodex.com">HTML Codex</a> Distributed By <a
                        class="border-bottom" href="https://themewagon.com">ThemeWagon</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->



    <!-- Back to Top -->
    <a href="#" class="btn btn-primary border-3 border-primary rounded-circle back-to-top"><i
            class="fa fa-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
@endsection

@section('jq-section')
<script>

    $(document).ready(function(){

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

        //..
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
                }

            })
        })

        //btn checkout
        $('#btn-checkout').click(function(){
            $orderList = ([]);
            $orderCode = "OD-POS-"+ Math.floor(Math.random() * 100000000); //script random code ဆိုပြီးရှာလည်းရတယ်။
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
                    type : 'get',
                    data : Object.assign({},$orderList) , //orderlist က ARRAY type ဖြစ်နေတာမို့ object ဖြစ်အောင်အရင် ပြောင်းရတယ်
                    url : '/product/temp/cart',
                    dataType : 'json',
                    success : function(response){
                        if(response.status == 'success'){
                            location.href = '/product/paymentPage';
                        }}

                    })
                    // console.log('success...');
            })
    })

</script>

@endsection
