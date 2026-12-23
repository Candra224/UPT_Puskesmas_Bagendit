@extends('admin.layout')
@section('title', 'Masuk')
@section('content')
<form method="post" action="{{ route('login') }}" class="card" style="max-width:400px;margin:10vh auto">
  @csrf
  <h1>Masuk admin</h1>
  <label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required>
  <label for="password">Kata sandi</label><input id="password" type="password" name="password" required>
  <label><input type="checkbox" name="remember"> Ingat saya</label>
  <button class="btn">Masuk</button>
</form>
@endsection
