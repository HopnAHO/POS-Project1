@extends('user.layouts.master')
@section('content')
    <!-- Fruits Shop Start-->
    <div class="container-fluid fruite py-5">
        <div class="container py-5">
            <h1>edit</h1>
                <!-- DataTales Example -->
            <div class="card shadow mb-4 col">
                <div class="card-header py-3">
                    <div class="">
                        <div class="">
                            <h6 class="m-0 font-weight-bold text-primary">User Profile ( <span
                                    class="text-danger">{{ Auth::user()->role }} Role</span> ) </h6>
                        </div>
                    </div>
                </div>
                <form action="{{ route('profile#EditProcess') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-3">

                                <img class="img-profile img-thumbnail" id="output"
                                    src="{{ asset(auth()->user()->profile == null ? 'admin/images/profile/profile-image.png' : 'profile/' . auth()->user()->profile) }}">


                                <input type="file" name="image" id=""
                                    class="form-control mt-1 @error('image') is-invalied @enderror"
                                    onchange="loadfile(event)">
                                @error('image')
                                    <small class="invalid-feedbadk text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1" class="form-label">
                                                Name</label>
                                            <input type="text" name="name"
                                                class="form-control @error('name') is-invalied @enderror "
                                                placeholder="Name..."
                                                value="{{ old('name', Auth::user()->name = !null ? Auth::user()->name : Auth::user()->nickname) }}">
                                            @error('name')
                                                <small class="invalid-feedbadk text-danger">{{ $message }}</small>
                                            @enderror

                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1" class="form-label">
                                                Email</label>
                                            <input type="text" name="email"
                                                class="form-control @error('email') is-invalied @enderror "
                                                value="{{ old('email', Auth::user()->email) }}" placeholder="Email...">
                                            @error('email')
                                                <small class="invalid-feedbadk text-danger">{{ $message }}</small>
                                            @enderror

                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1" class="form-label">
                                                Phone</label>
                                            <input type="text" name="phone"
                                                class="form-control @error('phone') is-invalied @enderror"
                                                value="{{ old('phone', Auth::user()->phone) }}" placeholder="09xxxxxx">
                                            @error('phone')
                                                <small class="invalid-feedbadk text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1" class="form-label">
                                                Address</label>
                                            <input type="text" name="address"
                                                class="form-control @error('address') is-invalied @enderror"
                                                value="{{ old('address', Auth::user()->address) }}"
                                                placeholder="Address">
                                            @error('address')
                                                <small class="invalid-feedbadk text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <input type="submit" value="Update" class="btn btn-primary mt-3">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
