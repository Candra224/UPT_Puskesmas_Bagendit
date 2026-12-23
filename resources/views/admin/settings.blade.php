@extends('admin.layout')
@section('title', 'Pengaturan')
@section('content')
<h1>Pengaturan situs</h1>
<form class="card" method="post" action="{{ route('admin.settings') }}">
  @csrf @method('put')
  @foreach (\App\Models\Setting::FIELDS as $key => $label)
    <label>{{ $label }}</label><textarea name="{{ $key }}" rows="2">{{ old($key, $values[$key] ?? '') }}</textarea>
  @endforeach
  <button class="btn">Simpan</button>
</form>
@endsection
