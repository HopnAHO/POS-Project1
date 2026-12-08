@extends('user.layouts.master')
@section('content')
    <div class="container-fluid py-5 mt-5">
        <div class="container py-5">
            <h1>Contact Us</h1>
            <p><i>WE HOPE YOUR SUGGESTION, OPINION. </i></p>
            <p><i>အဆင်မပြေမှု တစုံတရာရှိခဲ့ပါက ဆက်သွယ်မေးမြန်းနိုင်ပါတယ်။ လူကြီးမင်းတို့အတွက်အကောင်းဆုံးဝန်ဆောင်မှု ပေးနိုင်အောင်အမြဲကြိုးစားနေပါတယ်။ </i></p>

            <form action="{{route('contact#Process')}}" method="post">
                @csrf
                <input type="text" name="title" id="" class="form-control mb-2" value="{{old('title')}}" placeholder="Write title for your contact here, please...!">
                @error('title')
                    <small class="text-danger">{{$message}}</small>
                @enderror
                <textarea name="contact" id="" cols="30" rows="10" class="form-control mb-2"  placeholder="200 max words.....">{{old('contact')}}</textarea>
                @error('contact')
                    <small class="text-danger">{{$message}}</small>
                @enderror
                <button type="submit" class="form-control btn btn-outline-primary">Submit</button>
            </form>
        </div>
    </div>
@endsection
