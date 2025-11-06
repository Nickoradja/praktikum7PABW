@extends('layouts.app')
@section('title', 'Tambah Kontak')
@section('content')
<h2>Tambah Kontak Baru</h2>
<form action="{{ route('kontaks.store') }}" method="POST">
  @csrf
  <div class="mb-3">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Alamat</label>
    <textarea name="alamat" class="form-control" required></textarea>
  </div>
  <div class="mb-3">
    <label>No HP</label>
    <input type="text" name="no_hp" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary">Simpan</button>
  <a href="{{ route('kontaks.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
