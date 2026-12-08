@extends('user.layouts.master');
@section('content')
    <div class="container " style="margin-top: 150px">
        <div class="row">
            <div class="card col-12 shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <div class="col-5">
                            <h5 class="mb-4">Payment methods</h5>

                            @foreach ($payment as $item)
                                <div class="">
                                    <b>Name : {{ $item->account_name }}</b>
                                </div>

                                Account : {{ $item->account_number }} <br>

                                <b>Account Type : {{ $item->account_type }}</b>

                                <hr>
                            @endforeach


                        </div>
                        <div class="col">
                            <div class="card shadow-sm">
                                <div class="card-header">
                                    Payment Info
                                </div>
                                <div class="card-body">
                                    <div class="">
                                        <form action="{{ route('product#Process') }}" method="post"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="row mt-4">
                                                <div class="col">
                                                    <input type="text" name="name" id=""
                                                        value="{{ Auth::user()->name }}"
                                                        readonly
                                                        class="form-control @error('name') is_inavalid @enderror"
                                                        placeholder="User Name...">

                                                    @error('name')
                                                        <small class='text-danger'>{{$message}}</small>
                                                    @enderror
                                                </div>
                                                <div class="col">
                                                    <input type="text" name="phone" id=""
                                                        value="{{ old('phone',Auth::user()->phone) }}"
                                                        class="form-control @error('phone') is_inavalid @enderror"
                                                        placeholder="09xxxxxxxx">

                                                    @error('phone')
                                                        <small class='text-danger'>{{$message}}</small>
                                                    @enderror
                                                </div>
                                                <div class="col">
                                                    <input type="text" name="address" id=""
                                                        value="{{ old('address',Auth::user()->address) }}"
                                                        class="form-control @error('address') is_inavalid @enderror"
                                                        placeholder="Address...">

                                                    @error('address')
                                                        <small class='text-danger'>{{$message}}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row mt-4">
                                                <div class="col">
                                                    <select name="paymentType" id=""
                                                        class=" form-select @error('paymentType') is_inavalid @enderror">
                                                        <option value="{{ old('paymentType') }}">Choose Payment methods...</option>
                                                        @foreach ($payment as $item)
                                                            <option value="{{ $item['account_type'] }}"
                                                                @if (old('paymentType') == $item->account_type) selected @endif>
                                                                {{ $item->account_type }}</option>
                                                        @endforeach
                                                    </select>

                                                    @error('paymentType')
                                                        <small class='text-danger'>{{$message}}</small>
                                                    @enderror
                                                </div>
                                                <div class="col">
                                                    <input type="file" name="payslipImage" id=""
                                                        class="form-control @error('payslipImage') is_invalid @enderror">
                                                    @error('payslipImage')
                                                        <small class='text-danger'>{{$message}}</small>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row mt-4">
                                                <div class="col">
                                                    <input type="hidden" name="orderCode"
                                                        value="{{ $cart[0]['order_code'] }}">
                                                    Order Code : <span
                                                        class="text-secondary fw-bold">{{ $cart[0]['order_code'] }}</span>
                                                </div>
                                                <div class="col">
                                                    <input type="hidden" name="totalAmount"
                                                        value="{{ $cart[0]['total_amount'] }}">
                                                    Total amt : <span class=" fw-bold">{{ $cart[0]['total_amount'] }}
                                                        mmk</span>
                                                </div>
                                            </div>

                                            <div class="row mt-4 mx-2">
                                                <button type="submit" class="btn btn-outline-success w-100"><i
                                                        class="fa-solid fa-cart-shopping me-3"></i> Order
                                                    Now...</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
