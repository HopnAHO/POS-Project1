@extends('admin.layout.master2');
@section('container2')
    <main class="main-wrapper">

        <!-- DataTales Example -->
        <div class="card shadow mb-4 col">
            <div class="card-header py-3">
                <div class="">
                    <div class="">
                        <h6 class="m-0 font-weight-bold text-primary">Account Information</h6>
                    </div>
                </div>
            </div>
            <form>
                <div class="card-body">
                    <div class="row ">
                        <div class="col-3 offset-2">
                            <img class="img-profile mt-4 w-100 rounded-2 shadow shadow-3" id="output"
                                src="{{ asset(auth()->user()->profile == null ? 'admin/images/profile/profile-image.png' : 'profile/' . auth()->user()->profile) }}">
                        </div>
                        <div class="col-5 offset-1 mt-5">
                            <div class="col h5 fs-5">Name :{{ auth()->user()->name == null ? auth()->user()->nickname : auth()->user()->name }}</div>
                            <div class="col h5 mt-3 fs-5">Email : {{ auth()->user()->email }}</div>
                            <div class="col h5 mt-3 fs-5">Phone : {{ auth()->user()->phone }}</div>
                            <div class="col h5 mt-3 fs-5">Address : {{ auth()->user()->address }}</div>
                            <div class="col row mt-3">
                                <div class="col-2 h5 fs-5">Role :</div>
                                <div class="col h5 text-danger fs-5">{{ auth()->user()->role }}</div>
                            </div>

                            <a href="{{ route('changePasswordPage') }}"
                                class=" btn bg-dark text-white btn-sm mt-3 rounded shadow-sm"><i
                                    class="fa-solid fa-lock pr-3"></i> Change Password</a>
                            <a href="{{ route('editProfilepPage') }}"
                                class=" btn bg-primary text-white btn-sm mt-3 rounded shadow-sm"> <i
                                    class="fa-solid fa-pen-to-square pr-3"></i> Edit Profile</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

    </main>
@endsection
