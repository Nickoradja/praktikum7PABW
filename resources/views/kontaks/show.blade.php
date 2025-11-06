@extends('layouts.app')
@section('title', 'Detail Kontak')
@section('content')
<h2>Detail Kontak</h2>
<div class="card p-3">
  <h5>{{ $kontak->nama }}</h5>
  <p><strong>Alamat:</strong> {{ $kontak->alamat }}</p>
  <p><strong>No HP:</strong> {{ $kontak->no_hp }}</p>
  <a href="{{ route('kontaks.edit', $kontak->id) }}" class="btn btn-warning">Edit</a>
  <a href="{{ route('kontaks.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
