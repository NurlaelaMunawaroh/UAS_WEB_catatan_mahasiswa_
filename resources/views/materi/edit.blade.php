@extends('layouts.app')

@section('content')

<h2>✏️ Edit Materi</h2>

<form method="POST" action="/materi/{{ $materi->id }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Mata Kuliah</label>
    <select name="mata_kuliah_id" class="form-control">
        @foreach($matakuliah as $mk)
            <option value="{{ $mk->id }}"
                {{ $materi->mata_kuliah_id == $mk->id ? 'selected' : '' }}>
                {{ $mk->nama_matakuliah }}
            </option>
        @endforeach
    </select>

    <label class="mt-2">Judul Materi</label>
    <input type="text" name="judul_materi"
           value="{{ $materi->judul_materi }}"
           class="form-control">

    <label class="mt-2">Catatan</label>
    <textarea name="catatan" class="form-control">{{ $materi->catatan }}</textarea>

    <label class="mt-2">Ganti File PDF (optional)</label>
    <input type="file" name="file_materi" class="form-control">

    <button class="btn btn-primary mt-3">Update</button>

</form>

@endsection