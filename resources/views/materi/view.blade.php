@extends('layouts.app')

@section('content')

<h2>Detail Materi</h2>

<div class="card p-3">

    <h4>{{ $materi->judul_materi }}</h4>

    <p>
        Mata Kuliah:
        {{ $materi->nama_matakuliah }}
    </p>

    <p>
        Catatan:
        {{ $materi->catatan }}
    </p>

    <a href="/materi" class="btn btn-secondary">
        Kembali
    </a>

</div>

@endsection