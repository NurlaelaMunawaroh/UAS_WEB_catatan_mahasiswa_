@extends('layouts.app')

@section('title', 'Tugas Kuliah')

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
                Tugas Kuliah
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

<!-- FORM TAMBAH TUGAS -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header-soft d-flex align-items-center">
        <i class="bi bi-plus-circle me-2" style="color: #2a5298; font-size: 20px;"></i>
        <span style="font-weight: 600; color: #1a2a6c;">Tambah Tugas Baru</span>
    </div>
    <div class="card-body">
        <form method="POST" action="/tugas">
            @csrf

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-book me-1" style="color: #2a5298;"></i> Mata Kuliah
                    </label>
                    <select
                        name="nama_matakuliah"
                        class="form-control"
                        required>
                        <option value="">Pilih Mata Kuliah</option>
                        @foreach($matakuliah as $mk)
                            <option value="{{ $mk->nama_matakuliah }}">
                                {{ $mk->nama_matakuliah }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-pencil me-1" style="color: #2a5298;"></i> Judul Tugas
                    </label>
                    <input
                        type="text"
                        name="judul_tugas"
                        class="form-control"
                        placeholder="Masukkan judul tugas"
                        required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-calendar-event me-1" style="color: #2a5298;"></i> Deadline
                    </label>
                    <input
                        type="date"
                        name="deadline"
                        class="form-control"
                        required>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-file-text me-1" style="color: #2a5298;"></i> Deskripsi
                    </label>
                    <textarea
                        name="deskripsi"
                        class="form-control"
                        rows="2"
                        placeholder="Deskripsi tugas (opsional)"></textarea>
                </div>

            </div>

            <button class="btn btn-primary-soft mt-3">
                <i class="bi bi-plus-circle me-2"></i> Tambah Tugas
            </button>

        </form>
    </div>
</div>

<!-- LIST TUGAS -->
<div class="row g-4">

    @forelse($data as $tugas)

        @php
            $hariIni = \Carbon\Carbon::today();
            $deadline = \Carbon\Carbon::parse($tugas->deadline);
            $sisaHari = $hariIni->diffInDays($deadline, false);
        @endphp

        <div class="col-md-4">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start">
                        <span class="badge" style="background: #2a5298; color: white; padding: 6px 14px; border-radius: 20px;">
                            {{ $tugas->nama_matakuliah }}
                        </span>

                        <!-- Status Deadline Badge -->
                        @if($sisaHari < 0)
                            <span class="badge" style="background: #dc3545; padding: 6px 12px; border-radius: 20px;">
                                🚨 Terlambat {{ abs($sisaHari) }} Hari
                            </span>
                        @elseif($sisaHari <= 3)
                            <span class="badge" style="background: #ffc107; color: #1a2a6c; padding: 6px 12px; border-radius: 20px;">
                                ⚠️ {{ $sisaHari }} Hari Lagi
                            </span>
                        @else
                            <span class="badge" style="background: #28a745; padding: 6px 12px; border-radius: 20px;">
                                ✅ {{ $sisaHari }} Hari
                            </span>
                        @endif
                    </div>

                    <h5 class="mt-3 fw-bold" style="color: #1a2a6c;">
                        {{ $tugas->judul_tugas }}
                    </h5>

                    @if($tugas->deskripsi)
                        <p class="text-muted small" style="min-height: 40px;">
                            {{ $tugas->deskripsi }}
                        </p>
                    @endif

                    <p class="text-muted small">
                        <i class="bi bi-calendar-event me-1"></i>
                        Deadline: <strong>{{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y') }}</strong>
                    </p>

                    <!-- Status Tugas -->
                    @if($tugas->status == 'selesai')
                        <span class="badge" style="background: #28a745; padding: 6px 14px; border-radius: 20px;">
                            ✅ Selesai
                        </span>
                    @else
                        <span class="badge" style="background: #6c757d; padding: 6px 14px; border-radius: 20px;">
                            ⏳ Belum Selesai
                        </span>
                    @endif

                    <hr>

                    <div class="d-flex gap-2 flex-wrap">

                        <!-- Ubah Status -->
                        <form method="POST" action="/tugas/{{ $tugas->id }}" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="{{ $tugas->status == 'selesai' ? 'belum selesai' : 'selesai' }}">
                            <button class="btn btn-sm px-3"
                                    style="background: #ffc107; color: #1a2a6c; border: none; border-radius: 8px; font-weight: 600;">
                                <i class="bi bi-arrow-repeat me-1"></i>
                                {{ $tugas->status == 'selesai' ? 'Belum Selesai' : 'Selesai' }}
                            </button>
                        </form>

                        <!-- Hapus -->
                        <form method="POST" action="/tugas/{{ $tugas->id }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm px-3"
                                    style="background: #dc3545; color: white; border: none; border-radius: 8px;"
                                    onclick="return confirm('Yakin hapus tugas ini?')">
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
                    <i class="bi bi-inbox" style="font-size: 48px; color: #b0b8c5; display: block; margin-bottom: 12px;"></i>
                    <h5 class="text-muted">Belum ada tugas</h5>
                    <p class="text-muted small">Tambahkan tugas baru melalui form di atas</p>
                </div>
            </div>
        </div>

    @endforelse

</div>

@endsection