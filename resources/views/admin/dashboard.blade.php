@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
<h1>Dashboard</h1>
<div class="grid">
  @foreach (\App\Models\Content::TYPES as $key => $label)
    <a class="card" href="{{ route('admin.content.index', $key) }}"><span class="num">{{ $counts[$key] ?? 0 }}</span>{{ $label }}</a>
  @endforeach
</div>
<div class="card">
  <b>Terakhir diubah</b>
  <table>
    @forelse ($latest as $item)
      <tr><td><a href="{{ route('admin.content.edit', [$item->type, $item]) }}">{{ $item->title }}</a></td><td>{{ \App\Models\Content::TYPES[$item->type] }}</td><td>{{ $item->updated_at->diffForHumans() }}</td></tr>
    @empty
      <tr><td>Belum ada data. Mulai dari menu Berita.</td></tr>
    @endforelse
  </table>
</div>
@endsection
