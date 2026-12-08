@extends('admin.layout.master2')
@section('container2')
    <div>
        <main class="main-wrapper">

            <div class='mt-3'>
                <div class="row">
                    <div class="col-4 offset-1 mt-4">
                        <div class="card">
                            <div class="card-header bg-primary ">
                                <h3 class="text-white">Payment Method</h3>
                            </div>
                            <div class="card-body">
                                <form action="{{route('paymentProcess')}}" method="post">
                                    @csrf

                                    <input type="text" placeholder="Account number" name='accNumber' class="form-control  @error('accNumber') is-invalid @enderror">
                                    @error('accNumber')
                                    <small class="invalid-feedback">{{$message}}</small>
                                    @enderror

                                    <input type="text" placeholder="Account Name" name='accName' class="form-control mt-3  @error('accName') is-invalid @enderror">
                                    @error('accName')
                                    <small class="invalid-feedback">{{$message}}</small>
                                    @enderror

                                    <input type="text" placeholder="Account Type" name='accType' class="form-control mt-3  @error('accType') is-invalid @enderror">
                                    @error('accType')
                                    <small class="invalid-feedback">{{$message}}</small>
                                    @enderror
                                    <div>
                                        <input type="submit" value="Insert" class="btn btn-outline-primary mt-3">
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-5 offset-1 mt-4">
                        <div class="card">
                            <div class="card-header bg-primary ">
                                <div class="">
                                    <h3 class="p-2 text-white">Payment List</h3>
                                </div>
                            </div>
                            <table class="table table-hover shadow-sm">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th class="ps-5">Account Number</th></th>
                                        <th class="">Account Name</th>
                                        <th class="">Account Type</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($payment as $item)
                                        <tr>
                                        <td class="ps-5">{{$item->account_number}}</td>
                                        <td>{{$item->account_name}}</td>
                                        <td>{{$item->account_type}}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <span class="d-flex justify-content-end">{{ $payment->links() }}</span>

                        </div>
                    </div>
                </div>
            </div>
        </main>
   </div>
@endsection
