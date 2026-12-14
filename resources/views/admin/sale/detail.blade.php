@extends('admin.layout.master2')
@section('container2')
    <main class="main-wrapper">
        <h2 class="mb-4"><b>Order Code - <i>{{$totalAmt->order_code}}</i></b></h2>
        <h4 class="mb-3"> <b>Customer Name - <i>{{$totalAmt->name}} </i></b> </h4>
        <h4><b>Total Amount - {{$totalAmt->total_amt}} </b></h4> <span class="text-danger mb-3">(Contain Delivary Charges)</span>

        <table class="table table-hover shadow-sm">
            <thead class="bg-primary text-white">
                <tr>
                    <th class="ps-4 col-3">Item Name</th>
                    <th class="">Image</th>
                    <th class="">Order Qty</th>
                    <th class="">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($saleDetail as $item)
                  <tr>
                    <td class="ps-5 col-3"><b>{{$item->name}}</b></td>
                    <td class=""><img src="{{asset('product/'.$item->photo)}}" alt="" width="15%" class="rounded rounded-2 border border-2"> </td>
                    <td class=""><b>{{$item->count}}</b></td>
                    <td class=""><b>{{$item->price}}</b></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="row">
            <div class="col">
                <a href="{{route('sale#Info')}}" class="btn btn-outline-primary">Back</a>
            </div>

        </div>
    </main>
@endsection
