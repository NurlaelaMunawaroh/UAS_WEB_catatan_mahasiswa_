@extends('layouts.app')

@section('title', 'Modul Materi')

@section('content')

<!-- HEADER DENGAN LOGO -->
<div class="p-4 mb-4 rounded-4 shadow"
     style="background: linear-gradient(135deg, #1a2a6c 0%, #2a5298 100%);">
    <div class="d-flex align-items-center">
        <div style="width: 50px; height: 50px; background: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin-right: 15px;">
            <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 30px; height: 30px;">
                <rect x="20" y="35" width="60" height="45" rx="4" fill="#1a2a6c" stroke="white" stroke-width="3"/>
                <line x1="35" y1="45" x2="65" y2="45" stroke="white" stroke-width="2.5"/>
                <line x1="35" y1="52" x2="65" y2="52" stroke="white" stroke-width="2.5"/>
                <line x1="35" y1="59" x2="55" y2="59" stroke="white" stroke-width="2.5"/>
                <path d="M50 18 L18 35 L50 52 L82 35 L50 18Z" fill="white" stroke="#1a2a6c" stroke-width="3"/>
                <rect x="44" y="50" width="12" height="8" fill="white" rx="2"/>
                <circle cx="50" cy="58" r="4" fill="#1a2a6c"/>
                <rect x="38" y="64" width="24" height="6" rx="2" fill="white"/>
                <rect x="42" y="70" width="16" height="8" rx="2" fill="white"/>
            </svg>
        </div>
        <div>
            <h2 class="fw-bold mb-0 text-white">
                Modul Materi
            </h2>
        </div>
    </div>
</div>

<!-- ALERT -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- FORM TAMBAH MATERI -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header-soft d-flex align-items-center">
        <i class="bi bi-plus-circle me-2" style="color: #2a5298; font-size: 20px;"></i>
        <span style="font-weight: 600; color: #1a2a6c;">Tambah Materi Baru</span>
    </div>
    <div class="card-body">
        <form method="POST" action="/materi" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-book me-1" style="color: #2a5298;"></i> Mata Kuliah
                    </label>
                    <select name="mata_kuliah_id" class="form-control" required>
                        <option value="">Pilih Mata Kuliah</option>
                        @foreach($matakuliah as $mk)
                            <option value="{{ $mk->id }}">
                                {{ $mk->nama_matakuliah }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-pencil me-1" style="color: #2a5298;"></i> Judul Materi
                    </label>
                    <input type="text" name="judul_materi" class="form-control" placeholder="Masukkan judul materi" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-file-pdf me-1" style="color: #dc3545;"></i> File PDF
                    </label>
                    <input type="file" name="file_materi" class="form-control" accept=".pdf" required>
                    <small class="text-muted">Upload file PDF maksimal 5MB</small>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-file-text me-1" style="color: #2a5298;"></i> Catatan
                    </label>
                    <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan tambahan (opsional)"></textarea>
                </div>

            </div>

            <button class="btn btn-primary-soft mt-3">
                <i class="bi bi-plus-circle me-2"></i> Simpan Materi
            </button>

        </form>
    </div>
</div>

<!-- LIST MATERI -->
<div class="row g-4">

    @forelse($data as $m)

        <div class="col-md-4">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start">
                        <span class="badge" style="background: #2a5298; color: white; padding: 6px 14px; border-radius: 20px;">
                            <i class="bi bi-book me-1"></i> {{ $m->nama_matakuliah }}
                        </span>
                    </div>

                    <h5 class="mt-3 fw-bold" style="color: #1a2a6c;">
                        {{ $m->judul_materi }}
                    </h5>

                    @if($m->catatan)
                        <p class="text-muted small" style="min-height: 40px;">
                            {{ $m->catatan }}
                        </p>
                    @endif

                    <hr>

                    <!-- Link PDF -->
                    <div class="text-center py-2">
                        <a href="{{ route('materi.view', $m->id) }}"
                           target="_blank"
                           class="text-decoration-none"
                           style="display: inline-block; transition: transform 0.3s ease;"
                           onmouseover="this.style.transform='scale(1.1)'"
                           onmouseout="this.style.transform='scale(1)'">
                            <i class="bi bi-file-pdf" style="font-size: 60px; color: #dc3545;"></i>
                        </a>
                        <p class="text-muted small mb-0">Klik ikon untuk melihat PDF</p>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i>
                            {{ \Carbon\Carbon::parse($m->created_at)->format('d M Y') }}
                        </small>

                        <form action="/materi/{{ $m->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm px-3"
                                    style="background: #dc3545; color: white; border: none; border-radius: 8px;"
                                    onclick="return confirm('Yakin hapus materi ini?')">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </form>
                    </div>

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body text-center py-5">
                    <i class="bi bi-folder2-open" style="font-size: 48px; color: #b0b8c5; display: block; margin-bottom: 12px;"></i>
                    <h5 class="text-muted">Belum ada materi</h5>
                    <p class="text-muted small">Tambahkan materi baru melalui form di atas</p>
                </div>
            </div>
        </div>

    @endforelse

</div>

@endsection