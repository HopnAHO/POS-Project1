@extends('admin.layout.master')
@section('adminMainDashboard')
   <div>
        <main class="main-wrapper">

            <div class='mt-3 ms-5'>
                <div>
                    <a href="{{route('category#list')}}" class="mb-3 btn btn-outline-primary">BACK</a>
                </div>
                <div class="row">
                    <div class="col-4">
                        <div class="card">
                            <div class="card-header">
                                <h1>Update Category</h1>
                            </div>
                            <div class="card-body">
                                <form action="{{route('category#update',$category->id)}}" method="post">
                                    @csrf

                                    <input type="text" placeholder="Search Category" value="{{old('categoryList',$category->name)}}" name='categoryList' class="form-control mb-3 @error('categoryList') is-invalid @enderror">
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
            </div>
        </main>
   </div>
@endsection()
