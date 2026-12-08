@extends('admin.layout.master2');
@section('container2')
       <div>
        <main class="main-wrapper">

            <div class='mt-3 ms-5'>
                <div class="row">
                    <div class="col-5 offset-3">
                        <div class="card">
                            <div class="card-header">
                                <h1>Create New Admin</h1>
                            </div>
                            <div class="card-body">
                                <form action={{route('addNewAdmin')}} method="post">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="exampleFormControlInput1" class="form-label text-dark fw-semibold">Name</label>
                                        <input type="text" name="name"  class="form-control @error("name") is-invalid @enderror"  placeholder="name">
                                        @error('name')
                                            <small class='invalid-feedback'>{{$message}}</small>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleFormControlInput1" class="form-label text-dark fw-semibold">Email</label>
                                        <input type="text" name="email"  class="form-control @error("email") is-invalid @enderror"  placeholder="email">
                                        @error('email')
                                            <small class='invalid-feedback'>{{$message}}</small>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleFormControlInput1" class="form-label text-dark fw-semibold">password</label>
                                        <input type="password" name="password" class="form-control  @error("password") is-invalid @enderror"  placeholder="password">
                                        @error('password')
                                            <small class='invalid-feedback'>{{$message}}</small>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleFormControlInput1" class="form-label text-dark fw-semibold">Confirm password</label>
                                        <input type="password" name="confirmPassword"  class="form-control @error("confirmPassword") is-invalid @enderror"  placeholder="confrim password">
                                        @error('confirmPassword')
                                            <small class='invalid-feedback'>{{$message}}</small>
                                        @enderror
                                    </div>
                                    <div>
                                        <input type="submit" value="Add New Admin" class="btn btn-outline-primary mt-3 offset-8">
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
        </main>
   </div>
@endsection

