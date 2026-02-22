@extends('../layouts.app')


@section('title','ebd-w0-Insert Tag')


@section('header')
    <h1 class="text-center text-6xl text-red-600">Create Movie</h1>
@endsection


@section('content')
<div class="container mt-2">
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left mb-2">
                <h2>Add Movie</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route('movie.index') }}"> Back</a>
            </div>
        </div>
    </div>
    
    @if(session('status'))
    <div class="alert alert-success mb-1 mt-1">
        {{ session('status') }}
    </div>
    @endif
    <form action="{{ route('movie.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>ชื่อหนัง :</strong>
                    <input class=" py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" name="mov_name_th" type="text" placeholder="ชื่อหนัง">
                    @error('mov_name_th')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <strong>ปี :</strong>
                    <input class=" py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" name="mov_year" type="text" placeholder="ปี">
                    @error('mov_year')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                    @enderror
                </div>

                 <div class="form-group">
                    <strong>ค่าตั๋ว :</strong>
                    <input class=" py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" name="mov_budget" type="text" placeholder="ค่าตั๋ว">
                    @error('mov_budget')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <strong>รายได้ :</strong>
                    <input class=" py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" name="mov_income" type="text" placeholder="รายได้">
                    @error('mov_income')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <strong>ค่าย :</strong>
                    <select name="mov_dtc_id" id="mov_dtc_id" class=" py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        @foreach ($distributors as $item)
                            <option value="{{ $item->id}}">
                                {{ $item->dtb_name}}
                            </option>
                        @endforeach
                    </select>
                    @error('mov_dtc_id')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                    @enderror
                </div>


            </div>
            <button type="submit" class="px-3 py-1 rounded bg-red-600 text-white">Submit</button>
        </div>
    </form>
</div>
@endsection