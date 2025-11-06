@extends('layouts.app')
@section('title', 'Edit Kontak')
@section('content')
<h2>Edit Kontak</h2>
<form action="{{ route('kontaks.update', $kontak->id) }}" method="POST">
  @csrf
  @method('PUT')
  <div class="mb-3">
    <label>Nama</label>
    <input type="text" name="nama" value="{{ $kontak->nama }}" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Alamat</label>
    <textarea name="alamat" class="form-control" required>{{ $kontak->alamat }}</textarea>
  </div>
  <div class="mb-3">
    <label>No HP</label>
    <input type="text" name="no_hp" value="{{ $kontak->no_hp }}" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary">Update</button>
  <a href="{{ route('kontaks.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
