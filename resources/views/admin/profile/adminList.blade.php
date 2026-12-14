@extends('admin.layout.master2');
@section('container2')

    <main class="main-wrapper">
        <div class="row">
            <div class="col">
                <div class="row">
                    <div class="col-5 offset-5">
                        <form action="{{route('admin#list#page')}}" method="get">
                            @csrf
                            <div class="row">
                                <div class="col-8 offset-1">
                                    <input type="text" name="searchKey" id="" class="form-control" old={{request('searchKey')}} placeholder='search key'>
                                </div>
                                <div class="col-3">
                                    <button type="submit" class="form-control btn btn-outline-primary">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-2">
                        <a href="{{ route('user#List#Page') }}" class="btn btn-sm bg-primary text-white shadow-sm mb-3">User List</a>
                    </div>
                </div>

                <table class="table table-hover shadow-sm">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th class="ps-3">id</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Created Date</th>
                            <th>Platform</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                         @foreach($admin as $item)
                        <tr>
                            <td class="ps-3">{{$item['id']}}</td>
                            <td>{{$item['name']}}</td>
                            <td>{{$item['email']}}</td>
                            <td>{{$item['address']}}</td>
                            <td>{{$item['phone']}}</td>
                            <td><button class="btn btn-danger shadow-sm">{{$item['role']}}</button></td>
                            <td>{{$item->created_at->format('j-f-y')}}</td>
                            <td>
                                @if($item->provider == 'google')<i class="fa-brands fa-google"></i>@endif
                                @if($item->provider == 'github')<i class="fa-brands fa-github"></i>@endif
                                @if($item->provider == 'simple')<i class="fa-solid fa-file-signature"></i>@endif
                            </td>
                            @if ($item->role != 'superadmin')
                                <td><a href="{{route('deleteAdmin',$item->id)}}"><i class="fa-solid fa-trash text-danger"></i></a></td>
                            @endif

                        </tr>
                        @endforeach

                    </tbody>

                </table>
                <span class="d-flex justify-content-end">{{ $admin->links() }}</span>
            </div>


        </div>
    </main>
@endsection
