@extends('user.layouts.master')
@section('content')
<!-- Fruits Shop Start-->
<div class="container-fluid fruite py-5">
    <div class="container py-5">
        <div class="tab-class text-center">
            <div class="tab-content">
                <div id="tab-1" class="tab-pane fade show p-0 active">
                    <div class="row g-4 mt-3">
                        <div class="col-4">
                            <div class="row">

                                <div class="col-12 mt-3">
                                    <div class="row">
                                        <div class=" col-6 nav nav-pills d-inline-flex ">
                                            <div class="row">
                                                <div class=" col-12 nav-item">
                                                    <a class="d-flex py-2 bg-light rounded-2 active"
                                                        href="{{ route('userHome', ['id' => 'allpro']) }}">
                                                        <span class="text-dark" style="width: 130px;">All
                                                            Products</span>
                                                    </a>
                                                </div>
                                                <div
                                                    class="col-12 form mt-4 border border-1 rounded rounded-2 border-success shadow-sm">
                                                    <label for="form_style" class="text-success p-2">
                                                        <h5 class="mt-2">Search by Price</h5>
                                                    </label>
                                                    <form action="{{ route('userHome') }}" method="get"
                                                        id="form_style" class="p-3">
                                                        @csrf
                                                        <input type="text" name="minPrice" value=""
                                                            placeholder="Miniman Price" id=""
                                                            class="form-control mb-3">
                                                        <input type="text" name="maxPrice" value=""
                                                            placeholder="Maximan Price" id=""
                                                            class="form-control mb-3">
                                                        <input type="submit" value="Search"
                                                            class="btn btn-secondary text-white">
                                                    </form>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-6 dropdown text-start">
                                            <button class="btn btn-secondary dropdown-toggle text-white" type="button"
                                                id="dropdownMenuButton1" data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                                Categories
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                                @foreach ($category as $item)
                                                    <li><a class="dropdown-item"
                                                            href="{{ route('userHome', ['id' => $item->id]) }}">{{ $item->name }}</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-8">
                            <div class="row g-4">
                                {{-- sort by --}}
                                <div class="col-4 mb-3">
                                    <form action="{{ route('userHome') }}" method="get" class="mt-2 mb-1">
                                        @csrf
                                        <select name="sortBy" id=""
                                            class="w-75  p-2 border border-success rounded rounded-2">
                                            <option value="">Sort</option>
                                            <option value="name,asc">A-Z</option>
                                            <option value="name,desc">Z-A</option>
                                            <option value="price,asc">Lowest Price</option>
                                            <option value="price,desc">Height Price</option>
                                            <option value="created_at,asc">oldest</option>
                                            <option value="created_at,desc">Newest</option>
                                        </select>
                                        <button type="submit"
                                            class=" ml-3 p-2 border border-success rounded rounded-2"><i
                                                class="fa-solid fa-chevron-right"></i></button>

                                    </form>
                                </div>
                                {{-- searh bar --}}
                                <div class="col-7 offset-1 mb-3">
                                    <div class="row p-2 ">
                                        <form action="{{ route('userHome') }}" method="get" class="">
                                            <input type="text" name="searchKey" id=""
                                                class="border border-success rounded rounded-2 col-7 p-2"
                                                placeholder="Search.....">
                                            <input type="submit" value="Search"
                                                class=" btn btn-secondary text-white col-3">
                                        </form>
                                    </div>
                                </div>
                                {{-- show item --}}
                                @foreach ($product as $item)
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="rounded position-relative fruite-item">
                                            <div class="fruite-img">
                                                <a href="{{ route('detail#Page', [$item->id, $item->category_id]) }}"><img
                                                        src="{{ asset('product/' . $item->photo) }}"
                                                        style="width: 300px; height: 200px;"
                                                        class="img-fluid w-100 rounded-top" alt=""></a>
                                            </div>
                                            <div class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                                                style="top: 10px; left: 10px;">{{ $item->category_name }}</div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <h4>{{ $item->name }}</h4>
                                                <p>{{ Str::words($item->description, '10', ' see more...') }}</p>
                                                <div class="d-flex justify-content-between flex-lg-wrap">
                                                    <p class="text-dark fs-5 fw-bold mb-0">{{ $item->price }} MMK</p>
                                                    <a href="#"
                                                        class="btn border border-secondary rounded-pill px-3 text-primary"><i
                                                            class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                                                        cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                <div class="col-12 d-flex justify-content-center">{{ $product->links() }}</div>

                            </div>

                        </div>
                    </div>
                </div>
                @endsection
