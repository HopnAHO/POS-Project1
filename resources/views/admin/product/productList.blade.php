@extends('admin.layout.master2');
@section('container2')
    <main class="main-wrapper">
        <div class="row ps-5">
            <div class="col">
                <div class="row mb-3">
                    <div class="col">
                        <form action="{{ route('product#List#Page') }}" method="get">
                            @csrf
                            <div class="row">
                                <div class="col-10">
                                    <input type="text" name="searchKey" id="" class="form-control" placeholder="search ....." old={{ request('searchKey')}}>
                                </div>
                                <div class="col-1">
                                    <button type="submit" class="btn btn-outline-primary">Search</button>
                                </div>
                            </div>

                        </form>
                    </div>
                    <div class="col offset-1 ">
                        <a href="{{ route('product#List#Page','lowAmt') }}" class="btn btn-outline-danger text-danger ">Low quantity products</a>
                    </div>
                    <div class="col ">
                        <div class="btn btn-outline-primary text-dark ">Product Qty ( {{count($productList)}} )</div>
                    </div>
                    <div class="col ">
                        <a href="{{ route('product#List#Page') }}" class="btn btn-outline-secondary text-secondary ">Show all product list</a>
                    </div>
                </div>

                <table class="table table-hover shadow-sm">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th class="ps-5">Name</th>
                            <th>Image</th>
                            <th>price</th>
                            <th>stocks</th>
                            <th>Category</th>
                            <th>Create Date</th>
                            <th><i class="fa-solid fa-wrench"></i></th>
                        </tr>
                    </thead>

                    <tbody>
                        @if (count($productList) != 0)
                            @foreach ($productList as $item)
                                <tr>
                                    <td class="ps-5">{{ $item['name'] }}</td>
                                    <td class="col-2"><img src="{{ asset('product/' . $item->photo) }}"
                                            class="w-75 img-thumbnail  shadow-sm" alt=""></td>
                                    <td>{{ $item['price'] }} mmk</td>
                                    <td class="col-2">
                                        @if ($item->stock <= 3)
                                            <button type="button" class="btn btn-secondary position-relative">
                                                {{ $item->stock }}
                                                <span
                                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                                    Low stock
                                                </span>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-secondary position-relative">
                                                {{ $item->stock }}
                                            </button>
                                        @endif
                                    </td>
                                    <td>{{ $item['category_name'] }}</td>
                                    <td>{{ $item->created_at->format('j-f-y') }}</td>
                                    <td>
                                        <a href="{{ route('delete#Product', $item->id) }} "
                                            class="btn btn-outline-danger mr-1"><i class="fa-solid fa-trash"></i></a>
                                        <a href="{{ route('product#Update#Page', $item->id) }} "
                                            class="btn btn-outline-primary mr-1"><i class="fa-solid fa-pen"></i></a>
                                        <a href="{{ route('product#detail#page', $item->id) }} "
                                            class="btn btn-outline-secondary"><i class="fa-solid fa-eye"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td class="text-mute text-center">
                                    <h3 class="">There is no data</h3>
                                </td>
                            </tr>
                        @endif


                        {{-- {{route('deleteAdmin',$item->id)}} --}}
                    </tbody>

                </table>
                <span class="d-flex justify-content-end mb-5">{{ $productList->links() }}</span>
            </div>
        </div>
    </div>
@endsection
