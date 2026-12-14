@extends('admin.layout.master2');
@section('container2')
    <main class="main-wrapper">
        <div class=" border border-2">
            <h2 class='text-center mb-5 mt-3 fw-bold'>Product Detail</h2>
            <div class='row'>
                <div class="col-4 offset-1">
                    <img class="w-100 img-thumbnail  shadow-sm" src="{{asset('product/'.$product->photo)}}" alt="">
                </div>
                <div class="col-5 offset-1">
                    <div>
                        <div class="border border-2 rounded-2 p-3 m-3">Item name - {{ $product->name}}</div>
                        <div class="border border-2 rounded-2 p-3 m-3">Item price - {{ $product->price}}</div>
                        <div class="border border-2 rounded-2 p-3 m-3">Item stock - {{ $product->stock}}</div>
                        <div class="card border border-2 border-primary rounded-3 mb-3">
                            <div class="card-header">
                                <h3 class=" text-center fw-bold">Descriptions</h3>
                            </div>
                            <div class="card-body col-12">
                                <textarea cols="60" rows="5" class=" rounded-3">{{$product->description}}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection
