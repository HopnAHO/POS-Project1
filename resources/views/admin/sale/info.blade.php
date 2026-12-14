@extends('admin.layout.master2')
@section('container2')
    <main class="main-wrapper">
        <h1>Sale Information</h1>
        <div class="row mb-3">
            <div class="col-5 offset-6">
                <form action="{{route('sale#Info')}}" method="get">
                    @csrf
                    <div class="row">
                        <div class="col">
                            <input type="text" placeholder="Search..." name="searchkey" class="form-control">
                        </div>
                        <div class="col">
                            <button class="btn btn-outline-primary" type="submit">Search</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col">
                <a href="{{route('sale#Info')}}" class="btn btn-outline-danger">See All</a>
            </div>
        </div>

        <table class="table table-hover shadow-sm">
            <thead class="bg-primary text-white">
                <tr>
                    <th class="ps-5">Order Confirm Date</th></th>
                    <th>Order Code</th>
                    <th>See Detail</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($saleInfo as $item)
                    <tr>
                        <td class="ps-5">{{$item->updated_at->format( 'j-F-Y , h:m')}} </td>
                        <td>{{$item->order_code}} </td>
                        <td><a href="{{route('sale#Detail',$item->order_code)}}">See Detail..</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
