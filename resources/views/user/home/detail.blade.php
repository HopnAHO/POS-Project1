@extends('user.layouts.master');
@section('content')

    <div class="container-fluid py-5 mt-5">
        <div class="container py-5">
            <div class="row g-4 mb-5">
                <div class="col-lg-8 col-xl-9 ">
                    <div class="m-3">
                        <div class="row">
                            <div class="col-2">
                                <h4><a href="{{ route('userHome') }}" class=""> <i
                                class="fa-solid fa-circle-chevron-left"></i> Home </a></h4>
                            </div>
                            <div class="col-1 offset-9">
                                <span class=" ms-4"><i class="fa-solid fa-eye">{{$view}}</i></span>
                            </div>
                        </div>
                    </div>
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class=" ">
                                <a href="#">
                                    <img src="{{ asset('product/' . $product->photo) }}" class="img-fluid rounded"
                                        alt="Image">
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <h4 class="fw-bold mb-3">{{ $product->name }}</h4>
                            <span><b>{{$netRating}} <i class="fa fa-star text-secondary"></i></b></span>
                            <span class="text-danger mb-3 ms-3">{{$product->stock}} (items left ! )</span>
                            <p class="mb-3"><b>Category - <i>{{ $product->category_name }}</i></b></p>
                            <h5 class="fw-bold mb-3"> {{ $product->price }} mmk</h5>

                            {{-- show by star --}}
                            {{-- @php
                                $star = number_format($netRating)
                            @endphp
                            <div>
                                @for ($i = 1 ; $i <= $star ; $i++ )
                                    <i class="fa fa-star text-secondary"></i>
                                @endfor
                                @for ($j = $star + 1 ; $j <= 5 ; $j++ )
                                    <i class="fa fa-star"></i>
                                @endfor
                            </div> --}}

                            <div class="d-flex mb-4">
                                <span class=" ">
                                    {{ $product->description }}
                                </span>
                            </div>
                            <p class="mb-4"></p>
                            <form action="{{route('add#ToCart')}}" method="post">
                                @csrf
                                <input type="hidden" name="userId" value="{{ Auth::user()->id }}">
                                <input type="hidden" name="productId" value="{{ $product->id }}">
                                <div class="input-group quantity mb-5" style="width: 100px;">
                                    <div class="input-group-btn">
                                        <button type="button" class="btn btn-sm btn-minus rounded-circle bg-light border">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </div>
                                    <input type="text" name="count"
                                        class="form-control form-control-sm text-center border-0" value="1">
                                    <div class="input-group-btn">
                                        <button type="button" class="btn btn-sm btn-plus rounded-circle bg-light border">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                <button type="submit"
                                    class="btn border border-secondary rounded-pill px-4 py-2 mb-4 text-primary"><i
                                        class="fa fa-shopping-bag me-2 text-primary"></i> Add to cart</button>

                                <button type="button" data-bs-toggle="modal" data-bs-target="#exampleModal"
                                    class="btn border border-secondary rounded-pill px-4 py-2 mb-4 text-primary"><i
                                        class="fa-solid fa-star me-2 text-secondary"></i> Rate this product</button>
                            </form>
                            <!-- Modal -->
                            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Rate this product
                                            </h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <form action="{{route('ratingProcess')}}" method="post">
                                            @csrf
                                            <div class="modal-body">
                                                <input type="hidden" name="productId" value="{{$product->id}}">
                                                    <div class="rating-css">
                                                        <div class="star-icon">
                                                            @if($UserRating == 0 )
                                                                <input type="radio" name="rating" value="1" id="rating1" checked >
                                                                <label for="rating1" class="fa fa-star"></label>
                                                                <input type="radio" name="rating" value="2" id="rating2" >
                                                                <label for="rating2" class="fa fa-star"></label>
                                                                <input type="radio" name="rating" value="3" id="rating3" >
                                                                <label for="rating3" class="fa fa-star"></label>
                                                                <input type="radio" name="rating" value="4" id="rating4" >
                                                                <label for="rating4" class="fa fa-star"></label>
                                                                <input type="radio" name="rating" value="5" id="rating5" >
                                                                <label for="rating5" class="fa fa-star"></label>
                                                            @endif
                                                                @if ($UserRating > 0)
                                                                    @for ($i = 1 ; $i <= $UserRating ; $i++)
                                                                    <input type="radio" name="rating" value="{{$i}}" id="rating{{$i}}" checked >
                                                                    <label for="rating{{$i}}" class="fa fa-star"></label>
                                                                @endfor
                                                                @for($j = $UserRating +1 ; $j <=5 ; $j++)
                                                                    <input type="radio" name="rating" value="{{$j}}" id="rating{{$j}}" >
                                                                    <label for="rating{{$j}}" class="fa fa-star"></label>
                                                                @endfor
                                                            @endif
                                                        </div>
                                                    </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Rating</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="col-lg-12">
                            <nav>
                                <div class="nav nav-tabs mb-3">
                                    <button class="nav-link active border-white border-bottom-0" type="button"
                                        role="tab" id="nav-about-tab" data-bs-toggle="tab"
                                        data-bs-target="#nav-about" aria-controls="nav-about"
                                        aria-selected="true">Description</button>
                                    <button class="nav-link border-white border-bottom-0" type="button" role="tab"
                                        id="nav-mission-tab" data-bs-toggle="tab" data-bs-target="#nav-mission"
                                        aria-controls="nav-mission" aria-selected="false">Customer Comments <span
                                            class=" btn btn-sm btn-secondary rounted shadow-sm">{{count($comment)}} comments</span>

                                    </button>
                                </div>
                            </nav>
                            <div class="tab-content mb-5">
                                <div class="tab-pane active" id="nav-about" role="tabpanel"
                                    aria-labelledby="nav-about-tab">
                                    <p>{{ $product->description }}</p>
                                </div>
                                <div class="tab-pane" id="nav-mission" role="tabpanel" aria-labelledby="nav-mission-tab">
                                    @foreach ($comment as $item)
                                        <div class="d-flex">
                                            <img src="{{asset($item->user_image != '' ? 'profile/'.$item->user_image : 'admin2/img/undraw_profile.svg')}}" class="img-fluid rounded-circle p-3"
                                                style="width: 100px; height: 100px;">
                                            <div class="">
                                                <p class="" style="font-size: 14px;">{{$item->created_at->format('j-F-Y , h:m')}}</p>
                                                <div class="d-flex justify-content-between">
                                                    <h5>{{$item->user_name != '' ? $item->user_name : $item->nickname}} </h5>

                                                </div>
                                                <p><i>{{$item->message}}</i></p>
                                            </div>
                                        </div>
                                        <hr>
                                    @endforeach
                                </div>
                                <div class="tab-pane" id="nav-vision" role="tabpanel">
                                    <p class="text-dark">Tempor erat elitr rebum at clita. Diam dolor diam ipsum et
                                        tempor
                                        sit. Aliqu diam
                                        amet diam et eos labore. 3</p>
                                    <p class="mb-0">Diam dolor diam ipsum et tempor sit. Aliqu diam amet diam et eos
                                        labore.
                                        Clita erat ipsum et lorem et sit</p>
                                </div>
                            </div>
                        </div>
                        <form action="{{route('commentProcess')}}" method="post">
                            @csrf
                            <input type="hidden" name="productId" value="{{$product->id}}">
                            <h4 class="mb-5 fw-bold">Leave a Comments</h4>
                            <div class="row g-1">
                                <div class="col-lg-12">
                                    <div class="border-bottom rounded ">
                                        <textarea name="comment" id="" class="form-control border-0 shadow-sm" cols="30" rows="8"
                                            placeholder="Your Review *" spellcheck="false"></textarea>
                                        @error('comment')
                                            <small class="text-danger">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="d-flex justify-content-between py-3 mb-5">
                                        <button type="submit" class="btn border border-secondary text-primary rounded-pill px-4 py-3">
                                            Post Comment</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @if (count($productList) <= 1)
                <div class='border border-1 border-rounded rounded-2'>
                    <h4 class="p-3 text-center">There is no relative products</h4>
                </div>
            @else
                <div class="row">
                    <h4 class="col-12 mb-3 fw-bold">Relative Products</h4>
                    @foreach ($productList as $item)
                        @if ($product->id != $item->id)
                            <div class="col-3">
                                <div class="card" style="width: 18rem; height: 28rem;">
                                    <div class="fruite-img">
                                        <img src="{{ asset('product/' . $item->photo) }}"
                                            style="width: 300px; height: 200px;" class="img-fluid w-100 rounded-top"
                                            alt="">
                                    </div>
                                    <div class="card-body">
                                        <h4 class="card-title">{{ $item->name }}</h4>
                                        <p class="text-dark fs-5 fw-bold mb-0">{{ $item->price }} MMK</p>
                                        <p class="card-text">{{ Str::words($item->description, '15', '...') }}</p>
                                        <a href="{{ route('detail#Page', [$item->id, $item->category_id]) }}"
                                            class="btn btn-primary">See detail</a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                    <div class="col-12 d-flex justify-content-center mt-3">{{ $productList->links() }}</div>
                </div>
            @endif
@endsection
