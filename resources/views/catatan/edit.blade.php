@extends('layouts.app')

@section('content')

<h2>✏️ Edit Catatan</h2>

<form method="POST" action="/catatan/{{ $catatan->id }}">
    @csrf
    @method('PUT')

    <label>Judul</label>
    <input type="text"
           name="judul"
           class="form-control"
           value="{{ $catatan->judul }}">

    <label class="mt-2">Isi Catatan</label>
    <textarea name="isi_catatan"
              class="form-control"
              rows="6">{{ $catatan->isi_catatan }}</textarea>

    <button class="btn btn-primary mt-3">
        Update
    </button>

</form>

@endsection