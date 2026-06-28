@extends('layouts.app')

@section('title', 'Catatan Pribadi')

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
                Catatan Pribadi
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

<!-- FORM TAMBAH CATATAN -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header-soft d-flex align-items-center">
        <i class="bi bi-pencil-square me-2" style="color: #2a5298; font-size: 20px;"></i>
        <span style="font-weight: 600; color: #1a2a6c;">Tambah Catatan Baru</span>
    </div>
    <div class="card-body">
        <form method="POST" action="/catatan">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-tag me-1" style="color: #2a5298;"></i> Judul
                </label>
                <input name="judul" class="form-control" placeholder="Judul catatan" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-file-text me-1" style="color: #2a5298;"></i> Isi Catatan
                </label>
                <textarea name="isi_catatan" class="form-control" rows="4" placeholder="Tulis catatan disini..." required></textarea>
            </div>

            <button class="btn btn-primary-soft">
                <i class="bi bi-plus-circle me-2"></i> Simpan Catatan
            </button>

        </form>
    </div>
</div>

<!-- LIST CATATAN -->
<div class="row g-4">

    @forelse($data as $c)

        <div class="col-md-6">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start">
                        <h5 class="fw-bold" style="color: #1a2a6c;">
                            <i class="bi bi-journal me-2" style="color: #2a5298;"></i>
                            {{ $c->judul }}
                        </h5>
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i>
                            {{ \Carbon\Carbon::parse($c->created_at)->format('d M Y, H:i') }}
                        </small>
                    </div>

                    <p class="text-muted mt-2" style="min-height: 60px;">
                        {{ $c->isi_catatan }}
                    </p>

                    <hr>

                    <div class="d-flex justify-content-end">
                        <form method="POST" action="/catatan/{{ $c->id }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm px-3"
                                    style="background: #dc3545; color: white; border: none; border-radius: 8px;"
                                    onclick="return confirm('Yakin hapus catatan ini?')">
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
                    <i class="bi bi-journal" style="font-size: 48px; color: #b0b8c5; display: block; margin-bottom: 12px;"></i>
                    <h5 class="text-muted">Belum ada catatan</h5>
                    <p class="text-muted small">Tambahkan catatan baru melalui form di atas</p>
                </div>
            </div>
        </div>

    @endforelse

</div>

@endsection