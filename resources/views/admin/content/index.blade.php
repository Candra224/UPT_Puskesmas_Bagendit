@extends('admin.layout')
@section('title', \App\Models\Content::TYPES[$type])
@section('content')
<h1>{{ \App\Models\Content::TYPES[$type] }}</h1>
<div class="bar">
  <form><input name="q" value="{{ request('q') }}" placeholder="Cari judul, lalu tekan Enter"></form>
  <a class="btn" href="{{ route('admin.content.create', $type) }}">Tambah data</a>
</div>
<div class="card">
  <table>
    <tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr>
    @forelse ($items as $item)
      <tr>
        <td>{{ $item->title }}</td><td>{{ $item->category }}</td>
        <td>{{ $item->is_published ? 'Terbit' : 'Draf' }}</td>
        <td>
          <a href="{{ route('admin.content.edit', [$type, $item]) }}">Ubah</a>
          <form method="post" action="{{ route('admin.content.destroy', [$type, $item]) }}" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
            @csrf @method('delete') <button class="link">Hapus</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="4">Belum ada data.</td></tr>
    @endforelse
  </table>
</div>
{{ $items->links('pagination::simple-default') }}
@endsection
