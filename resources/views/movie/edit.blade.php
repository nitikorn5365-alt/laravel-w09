@extends('layouts.app')
@if ($errors->any())
  <div class="alert alert-danger mb-3">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

@section('header')
    <h1 class="text-center text-6xl text-red-600">Edit Movie</h1>
@endsection

@section('content')

<div class="w-2/3 mx-auto my-10">
    <div class="row">
        <div class="">
            <div class="pull-right">
                <a class="my-4 font-bold rounded text-xs bg-green-500 hover:bg-green-500/80 text-white p-4" href="{{ route('movie.index') }}" enctype="multipart/form-data">
                    Back</a>
            </div>
        </div>
    </div>
    @if ($message = Session::get('success'))
    <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md" role="alert">
        <div class="flex">
          <div class="py-1"><svg class="fill-current h-6 w-6 text-teal-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z"/></svg></div>
          <div>
            <p class="font-bold">{{ $message }}</p>
          </div>
        </div>
      </div>
    @endif
<div class="bg-white rounded my-6">
    <form action="{{ route('movie.update',$movie->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
          <div class="col-xs-12 col-sm-12 col-md-12">
              <div class="form-group">
                  <strong>ชื่อหนัง :</strong>
                  <input class=" py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                   name="mov_name_th"
                   type="text"
                   placeholder="ชื่อหนัง"
                   value="{{$movie->mov_name_th}}">
                  @error('mov_name_th')
                  <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                  @enderror
              </div>

              <div class="form-group">
                  <strong>ปี :</strong>
                  <input class=" py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                   name="mov_year"
                   type="text"
                   placeholder="ปี"
                   value="{{$movie->mov_year}}">
                  @error('mov_year')
                  <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                  @enderror
              </div>
              <div class="form-group">
                  <strong>ค่าตั๋ว :</strong>
                  <input class=" py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                   name="mov_budget"
                   type="text"
                   placeholder="ค่าตั๋ว"
                   value="{{$movie->mov_budget}}">
                  @error('mov_budget')
                  <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                  @enderror
              </div>
              <div class="form-group">
                  <strong>รายได้ :</strong>
                  <input class=" py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                   name="mov_income"
                   type="text"
                   placeholder="รายได้"
                   value="{{$movie->mov_income}}">
                  @error('mov_income')
                  <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                  @enderror
              </div>
              <div class="form-group">
                  <strong>ค่าย :</strong>
                  <select name="mov_dtc_id" id="mov_dtc_id" class=" py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                      @foreach ($distributors as $item)
                          <option value="{{ $item->id}}"
                            @if ($item->id == $movie->mov_dtc_id)
                                @selected(true)
                            @endif
                          >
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