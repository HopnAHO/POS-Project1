@extends('admin.layout.master2');
@section('container2')
    <main class="main-wrapper">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('add#Product') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-3">

                                <img class="img-profile img-thumbnail" id="output"
                                    src="{{ asset('product/image/png-clipart-symbolize-drop-box-icon.png') }}">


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
                                                Product Name</label>
                                            <input type="text" name="name"
                                                class="form-control @error('name') is-invalied @enderror "
                                                placeholder="Product" value="{{ old('name') }}">
                                            @error('name')
                                                <small class="invalid-feedbadk text-danger">{{ $message }}</small>
                                            @enderror

                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1" class="form-label">
                                                Select Category </label>

                                            <select name="categoryId" id=""
                                                class="form-control @error('categoryId') is-invalied @enderror ">
                                                <option value="">Choice Category</option>
                                                @foreach ($categories as $item)
                                                    <option value="{{ $item['id'] }}"
                                                        @if (old('categoryId') == $item->id) selected @endif>
                                                        {{ $item['name'] }}</option>
                                                @endforeach
                                            </select>
                                            {{-- <input type="text" name="email" class="form-control @error('email') is-invalied @enderror " value="{{ old('email',Auth::user()->email) }}"
                                                        placeholder="Email..."> --}}
                                            @error('categoryId')
                                                <small class="invalid-feedbadk text-danger">{{ $message }}</small>
                                            @enderror

                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1" class="form-label">
                                                Price</label>
                                            <input type="text" name="price"
                                                class="form-control @error('price') is-invalied @enderror"
                                                value="{{ old('price') }}" placeholder="000">
                                            @error('price')
                                                <small class="invalid-feedbadk text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput1" class="form-label">

                                                Stock</label>
                                            <input type="text" name="stock"
                                                class="form-control @error('stock') is-invalied @enderror"
                                                value="{{ old('stock') }}" placeholder="000">
                                            @error('stock')
                                                <small class="invalid-feedbadk text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label for="exampleFormControlInput1" class="form-label">Description</label>
                                    <input type="text" name="description" value="{{ old('description') }}"
                                        class="w-100 form-control @error('description') is-invaliec @enderror">
                                    @error('description')
                                        <small class="invalid-feedbadk text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <input type="submit" value="Add" class="btn btn-primary mt-3">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="offset-10 mb-3">
                <a href="{{ route('product#List#Page') }}" class="btn btn-sm bg-primary text-white shadow-sm ">Product
                    List</a>
            </div>
        </div>
    </main>
@endsection

@push('loadImgScript')
    <script>
        function loadfile(event){
            var reader = new FileReader();
            reader.onload = function(){
                var output = document.getElementById('output');
                output.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endpush
