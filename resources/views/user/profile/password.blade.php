@extends('user.layouts.master')
@section('content')
    <!-- Fruits Shop Start-->
    <div class="container-fluid fruite py-5">
        <div class="container py-5">

            <div class="row">
                <div class="col-5">
                    <div class="card">
                        <div class="card-header">
                            <h1>Update Password</h1>
                        </div>
                        <div class="card-body">
                            <form action={{ route('password#Process') }} method="post">
                                @csrf
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label text-dark fw-bold">Old
                                        password</label>
                                    <input type="password" name="oldPassword"
                                        class="form-control @error('oldPassword') is-invalid @enderror"
                                        placeholder="password">
                                    @error('oldPassword')
                                        <small class='invalid-feedback'>{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label text-dark fw-bold">New
                                        password</label>
                                    <input type="password" name="newPassword"
                                        class="form-control  @error('newPassword') is-invalid @enderror"
                                        placeholder="new password">
                                    @error('newPassword')
                                        <small class='invalid-feedback'>{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label text-dark fw-bold">Confirm
                                        password</label>
                                    <input type="password" name="confirmPassword"
                                        class="form-control @error('confirmPassword') is-invalid @enderror"
                                        placeholder="confrim password">
                                    @error('confirmPassword')
                                        <small class='invalid-feedback'>{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="">
                                    <input type="submit" value="Update" class="btn btn-outline-primary mt-3 offset-10">
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
