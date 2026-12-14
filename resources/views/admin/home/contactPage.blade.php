@extends('admin.layout.master2')
@section('container2')
    <main class="main-wrapper">
        <h1>Contact</h1>
        <div class="row mb-3">
            <div class="col-5 offset-6">
                <form action="{{route('contact#Page')}}" method="get">
                    @csrf
                    <div class="row">
                        <div class="col">
                            <input type="text" placeholder="Search..." name="searchkey" class="form-control">
                        </div>
                        <div class="col">
                            <button class="btn btn-outline-primary" type="submit">Search</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col">
                <a href="{{route('contact#Page')}}" class="btn btn-outline-danger">See All</a>
            </div>
        </div>

        <table class="table table-hover shadow-sm">
            <thead class="bg-primary text-white">
                <tr>
                    <th class="ps-5">Contact created date</th></th>
                    <th class="col-1">Title</th>
                    <th class="col-1">User Name</th>
                    <th class="col-7">Message</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($contact as $item)
                    <tr>
                        <td class="ps-5">{{$item->updated_at->format( 'j-F-Y')}} </td>
                        <td class="col-1">{{$item->title}} </td>
                        @if ($item->user_name == null)
                            <td class="col1">{{$item->user_nickname}}</td>
                        @elseif ($item->user_nickname == null)
                            <td class="col-1">{{$item->user_name}}</td>
                        @endif
                        <td class="col-7">{{$item->message}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
