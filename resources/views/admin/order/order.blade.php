@extends('admin.layout.master2');
@section('container2')
    <main class="main-wrapper">
        <h3 class="fw-bold" >Customer Orders</h3>
        <div class="row mb-3">
            <div class="col-9">
                <form action="{{route('order#List#Page')}}" method="get">
                    @csrf
                    <div class="row">
                        <div class="col-4 offset-7">
                            <input type="text" name="searchKey" id="" class="form-control" placeholder="search by name or order code.....">
                        </div>
                        <div class="col-1">
                            <button type="submit" class="btn btn-outline-primary">Search</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-2 offset-1">
                <a href="{{route('order#List#Page')}}" class="btn btn-outline-primary ms-5">See All</a>
            </div>
        </div>


        <table class="table table-hover shadow-sm">
            <thead class="bg-primary text-white">
                <tr>
                    <th class="ps-3">Order Date</th>
                    <th>Order Code</th>
                    <th>Customer Name</th>
                    <th>Order Status</th>
                    <th></th>
                </tr>
            </thead>

            @foreach ($order as $item)
                <tbody>
                    <input type="hidden" name="order_code" value="{{$item->order_code}}" class="order_code">
                    <td class="ps-3">{{ $item->created_at->format('j-F-Y') }}</td>
                    <td><a href="{{route('order#Detail#Page',$item->order_code)}}" class="btn btn-outline-primary">{{ $item->order_code }}</a></td>
                    <td>{{ $item->user_name }}</td>
                    <td>
                        <select name="" id="" class="changeStatus">
                            <option value="0" @if($item->status == 0) selected @endif> Panding </option>
                            <option value="1" @if($item->status == 1) selected @endif> Order Confirm </option>
                            <option value="2" @if($item->status == 2) selected @endif> Order Reject </option>
                        </select>
                    </td>
                    <td>
                        @if ($item->status == 0)
                            <i class="fa-regular fa-hourglass-half text-warning"></i>
                        @elseif ($item->status == 1)
                            <i class="fa-regular fa-circle-check text-success"></i>
                        @elseif ($item->status == 2)
                            <i class="fa-solid fa-ban text-danger"></i>
                        @endif
                    </td>
                </tbody>
            @endforeach

        </table>
    </main>
@endsection

@section('scriptSource')
    <script>
        // $(document).ready(function(){
        //     $('.changeStatus').change(function(){
        //         $changeStatus = $(this).val();
        //         $orderCode = $(this).parents('tbody').find('.order_code').val();
        //         // console.log($changeStatus, $orderCode);

        //         $data = {
        //             'change_status' : $changeStatus,
        //             'order_code' : $orderCode
        //         };

        //         $.ajax ({
        //             'type' : 'get',
        //             'url' : '/order/changeStatus',
        //             'data' : $data,
        //             'dataType' : 'json',
        //             'success' : function(res){
        //                 res.status == 'success' ? location.reload() : '' ;
        //             }
        //         });
        //     })
        // })
        $(document).ready(function(){
            $('.changeStatus').change(function(){
                $chageStatus = $(this).val();
                $orderCode = $(this).parents('tbody').find('.order_code').val();
                // console.log($chageStatus ,$orderCode);

                $data = {
                    'change_status' : $chageStatus,
                    'order_code' : $orderCode
                };

                $.ajax({
                    'type' : 'get',
                    'data' : $data,
                    'url' : '/order/changeStatus',
                    'dataType' : 'json',
                    'success': function(res){
                        res.status == 'success' ? location.reload() : '' ;
                    }
                });

            })
        })
    </script>

@endsection
