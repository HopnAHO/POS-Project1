
@extends('admin.layout.master2')
@section('container2')
   <div>
        <main class="main-wrapper">

            <div class='mt-3'>
                <div class="row">
                    <div class="col-4 offset-1 mt-4">
                        <div class="card">
                            <div class="card-header bg-primary">
                                <h3 class="text-white">Category</h3>
                            </div>
                            <div class="card-body">
                                <form action="{{route('category#create')}}" method="post">
                                    @csrf

                                    <input type="text" placeholder="Set Category" name='categoryList' class="form-control mb-3 @error('categoryList') is-invalid @enderror">
                                    @error('categoryList')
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
                            <div class="card-header bg-primary"><h3 class="p-2 text-white">Categories List</h3></div>
                            @foreach ($categories as $item)
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-9">
                                                <p>{{$item->name}}</p>
                                            </div>
                                            <div class="col-3">
                                                <a class="pe-3" href="{{route('category#delete',$item->id)}}"><i class="fa-solid fa-trash"></i></a>
                                                <a href="{{route('category#UpdatePage',$item->id)}}"><i class="fa-solid fa-marker"></i></a>
                                            </div>
                                        </div>
                                </div>
                            @endforeach
                            <span class="d-flex justify-content-end">{{ $categories->links() }}</span>

                        </div>
                    </div>
                </div>
            </div>
        </main>
   </div>
@endsection()
