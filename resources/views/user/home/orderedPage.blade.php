@extends('user.layouts.master');
@section('content')
    <div class="container-fluid py-5 mt-5">
        <div class="container py-5">
            <h1 class="">order page</h1>
            <div class="table-responsive">
                <table class="table" id="productTable">
                    <thead>
                        <tr>
                            <th scope="col">Date</th>
                            <th scope="col">Order Code</th>
                            <th scope="col">Status</th>
                    </thead>
                    <tbody>

                        @foreach ($order as $item)
                            <tr>
                                <td>
                                    <p class="mb-0 mt-4">{{ $item->created_at}}</p>
                                </td>
                                <td>
                                    <p class="mb-0 mt-4 price">{{ $item->order_code}} mmk</p>
                                </td>
                                <td>
                                    @if ($item->status ==0 )
                                        <span class="btn btn-rounded btn-warning">Panding</span>
                                    @elseif ($item->status == 1)
                                        <span class="btn btn-rounded btn-success">Success</span>
                                    @else
                                        <span class="btn btn-rounded btn-danger">Reject</span>

                                    @endif
                                </td>


                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
