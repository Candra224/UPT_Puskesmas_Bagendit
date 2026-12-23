@extends('admin.layout')
@section('title', 'Form '.\App\Models\Content::TYPES[$type])
@section('content')
<h1>{{ $item->exists ? 'Ubah' : 'Tambah' }} {{ strtolower(\App\Models\Content::TYPES[$type]) }}</h1>
<form class="card" method="post" enctype="multipart/form-data"
      action="{{ $item->exists ? route('admin.content.update', [$type, $item]) : route('admin.content.store', $type) }}">
  @csrf @if ($item->exists) @method('put') @endif
  <label>Judul</label><input name="title" value="{{ old('title', $item->title) }}" required>
  <label>Kategori</label><input name="category" value="{{ old('category', $item->category) }}">
  <label>Tanggal</label><input type="date" name="date" value="{{ old('date', $item->date?->format('Y-m-d')) }}">
  <label>Isi</label><textarea name="body" rows="8">{{ old('body', $item->body) }}</textarea>
  <label>Foto (maks. 2 MB)</label><input type="file" name="image" accept="image/*">
  @if ($item->image)<img src="{{ asset('storage/'.$item->image) }}" alt="Foto saat ini" style="max-width:220px;border-radius:12px">@endif
  <label><input type="checkbox" name="is_published" value="1" @checked($errors->any() ? old('is_published') : $item->is_published)> Terbitkan</label>
  <button class="btn">Simpan</button>
</form>
@endsection
