@extends('layouts.app')

@section('content')

<div class="container">

    <!-- HEADER -->
    <div class="p-4 mb-4 rounded-4 text-white shadow"
         style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">

        <div class="d-flex align-items-center">
            <!-- Logo kecil -->
            <div style="width: 50px; height: 50px; background: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin-right: 15px;">
                <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 30px; height: 30px;">
                    <rect x="20" y="35" width="60" height="45" rx="4" fill="#1e3c72" stroke="white" stroke-width="3"/>
                    <line x1="35" y1="45" x2="65" y2="45" stroke="white" stroke-width="2.5"/>
                    <line x1="35" y1="52" x2="65" y2="52" stroke="white" stroke-width="2.5"/>
                    <line x1="35" y1="59" x2="55" y2="59" stroke="white" stroke-width="2.5"/>
                    <path d="M50 18 L18 35 L50 52 L82 35 L50 18Z" fill="white" stroke="#1e3c72" stroke-width="3"/>
                    <rect x="44" y="50" width="12" height="8" fill="white" rx="2"/>
                    <circle cx="50" cy="58" r="4" fill="#1e3c72"/>
                    <rect x="38" y="64" width="24" height="6" rx="2" fill="white"/>
                    <rect x="42" y="70" width="16" height="8" rx="2" fill="white"/>
                </svg>
            </div>
            <div>
                <h2 class="fw-bold mb-0">
                    Dashboard Mahasiswa
                </h2>
            </div>
        </div>

    </div>

    <!-- KARTU STATISTIK -->
    <div class="row mb-4 g-3">

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center p-2"
                 style="background: linear-gradient(135deg, #4facfe, #00f2fe); border-radius: 16px;">
                <div class="card-body text-white">
                    <h6 class="text-uppercase fw-bold mb-2">Mata Kuliah</h6>
                    <h2 class="fw-bold">{{ $totalMatkul }}</h2>
                    <span class="badge bg-white text-primary rounded-pill px-3 py-1 mt-1">Total</span>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center p-2"
                 style="background: linear-gradient(135deg, #f093fb, #f5576c); border-radius: 16px;">
                <div class="card-body text-white">
                    <h6 class="text-uppercase fw-bold mb-2">Tugas</h6>
                    <h2 class="fw-bold">{{ $totalTugas }}</h2>
                    <span class="badge bg-white text-danger rounded-pill px-3 py-1 mt-1">Total</span>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center p-2"
                 style="background: linear-gradient(135deg, #43e97b, #38f9d7); border-radius: 16px;">
                <div class="card-body text-white">
                    <h6 class="text-uppercase fw-bold mb-2">Materi</h6>
                    <h2 class="fw-bold">{{ $totalMateri }}</h2>
                    <span class="badge bg-white text-success rounded-pill px-3 py-1 mt-1">Total</span>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center p-2"
                 style="background: linear-gradient(135deg, #fa709a, #fee140); border-radius: 16px;">
                <div class="card-body text-white">
                    <h6 class="text-uppercase fw-bold mb-2">Catatan</h6>
                    <h2 class="fw-bold">{{ $totalCatatan }}</h2>
                    <span class="badge bg-white text-warning rounded-pill px-3 py-1 mt-1">Total</span>
                </div>
            </div>
        </div>

    </div>

    <!-- KONTEN UTAMA -->
    <div class="row g-4">

        <!-- MATA KULIAH -->
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm"
                 style="border-radius: 16px; overflow: hidden;">
                <div class="card-header"
                     style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; font-weight: 600; border: none;">
                    📚 Mata Kuliah Terbaru
                </div>
                <div class="card-body" style="max-height: 350px; overflow-y: auto;">

                    @forelse($matkulTerbaru as $mk)
                        <div class="border-bottom pb-2 mb-2">
                            <h6 class="fw-bold mb-1">{{ $mk->nama_matakuliah }}</h6>
                            <div class="d-flex flex-wrap gap-2 small text-muted">
                                <span><i class="bi bi-clock"></i> SKS: {{ $mk->sks }}</span>
                                <span><i class="bi bi-person"></i> {{ $mk->nama_dosen }}</span>
                                <span><i class="bi bi-calendar"></i> {{ $mk->hari }}</span>
                                <span><i class="bi bi-clock"></i> {{ $mk->jam }}</span>
                                <span><i class="bi bi-geo-alt"></i> {{ $mk->ruang_kelas }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center my-3">Belum ada mata kuliah.</p>
                    @endforelse

                </div>
            </div>
        </div>

        <!-- TUGAS -->
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm"
                 style="border-radius: 16px; overflow: hidden;">
                <div class="card-header"
                     style="background: linear-gradient(135deg, #f093fb, #f5576c); color: white; font-weight: 600; border: none;">
                    📝 Tugas Terbaru
                </div>
                <div class="card-body" style="max-height: 350px; overflow-y: auto;">

                    @forelse($tugasTerbaru as $t)
                        <div class="border-bottom pb-2 mb-2">
                            <h6 class="fw-bold mb-1">{{ $t->judul_tugas }}</h6>
                            <div class="small text-muted">
                                <div><i class="bi bi-book"></i> {{ $t->nama_matakuliah }}</div>
                                <div class="mt-1"><i class="bi bi-sticky"></i> {{ $t->catatan }}</div>
                                <div class="text-danger fw-bold mt-1">
                                    <i class="bi bi-clock"></i> Deadline: {{ $t->deadline }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center my-3">Belum ada tugas.</p>
                    @endforelse

                </div>
            </div>
        </div>

        <!-- MATERI -->
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm"
                 style="border-radius: 16px; overflow: hidden;">
                <div class="card-header"
                     style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; font-weight: 600; border: none;">
                    📂 Materi Terbaru
                </div>
                <div class="card-body" style="max-height: 350px; overflow-y: auto;">

                    @forelse($materiTerbaru as $m)
                        <div class="border-bottom pb-2 mb-2">
                            <h6 class="fw-bold mb-1">{{ $m->judul_materi }}</h6>
                            <div class="small text-muted">
                                <div><i class="bi bi-book"></i> {{ $m->nama_matakuliah }}</div>
                                <div><i class="bi bi-sticky"></i> {{ $m->catatan }}</div>
                            </div>
                            @if($m->file_materi)
                                <a href="{{ route('materi.view', $m->id) }}" target="_blank"
                                   class="btn btn-outline-danger btn-sm mt-2 rounded-pill">
                                    📄 Lihat PDF
                                </a>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted text-center my-3">Belum ada materi.</p>
                    @endforelse

                </div>
            </div>
        </div>

    </div>

    <!-- CATATAN (FULL WIDTH) -->
    <div class="mt-4">
        <div class="card border-0 shadow-sm"
             style="border-radius: 16px; overflow: hidden;">
            <div class="card-header"
                 style="background: linear-gradient(135deg, #fa709a, #fee140); color: white; font-weight: 600; border: none;">
                📒 Catatan Terbaru
            </div>
            <div class="card-body">

                @forelse($catatanTerbaru as $c)
                    <div class="border-bottom pb-2 mb-2">
                        <h6 class="fw-bold mb-1">{{ $c->judul }}</h6>
                        <p class="text-muted small mb-0">{{ $c->isi_catatan }}</p>
                    </div>
                @empty
                    <p class="text-muted text-center my-3">Belum ada catatan.</p>
                @endforelse

            </div>
        </div>
    </div>

</div>

@endsection