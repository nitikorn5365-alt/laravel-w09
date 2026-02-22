@extends('layouts.app')

@section('movie','ebd-id-w09')

@section('header')
<div class="flex items-center justify-between gap-4">
  <h1 class="text-2xl md:text-3xl font-bold text-red-600">Movie</h1>
  <a href="{{ route('movie.create') }}"
     class="px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700 transition">
    + Create Movie
  </a>
</div>
@endsection

@section('content')
@if (session('success'))
  <div class="mb-4 p-3 rounded bg-green-100 text-green-800 border border-green-200">
    {{ session('success') }}
  </div>
@endif

<x-table :headers="[
  ['label' => 'ID', 'class' => 'w-1/12'],
  ['label' => 'ชื่อหนัง', 'class' => 'w-4/12'],
  ['label' => 'ปี', 'class' => 'w-2/12'],
  ['label' => 'ค่าตั๋ว', 'class' => 'w-2/12'],
  ['label' => 'รายได้', 'class' => 'w-2/12'],
  ['label' => 'ค่าย', 'class' => 'w-2/12'],
  ['label' => 'จัดการ', 'class' => 'w-3/12'],
]">
 @forelse ($movies as $item)
<tr>
  <td class="border px-4 py-2 text-center">{{ $item->id }}</td>
  <td class="border px-4 py-2">{{ $item->mov_name_th }}</td>
  <td class="border px-4 py-2 text-center">{{ $item->mov_year }}</td>
  <td class="border px-4 py-2 text-right">{{ $item->mov_budget }}</td>
  <td class="border px-4 py-2 text-right">{{ $item->mov_income }}</td>
  <td class="border px-4 py-2">
    {{ $item->distributor->dtb_name ?? '-' }}
  </td>

  <td class="border px-4 py-2">
    <div class="flex items-center justify-center gap-2">
      <a href="{{ route('movie.edit', $item->id) }}" class="px-3 py-1 rounded bg-yellow-500 text-white">แก้ไข</a>
      <a href="{{ route('movie.show', $item->id) }}" class="px-3 py-1 rounded bg-blue-500 text-white">แสดง</a>
      <form action="{{ route('movie.destroy', $item->id) }}" method="POST" onsubmit="return confirm('ยืนยันลบรายการนี้?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="px-3 py-1 rounded bg-red-600 text-white">ลบ</button>
      </form>
    </div>
  </td>
</tr>
@empty
<tr>
  <td colspan="7" class="border px-4 py-2 text-center text-red-600">
    No movies found.
  </td>
</tr>
@endforelse
</x-table>
@endsection