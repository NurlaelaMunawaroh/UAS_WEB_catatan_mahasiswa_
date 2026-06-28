@extends('layouts.app')

@section('title', 'Mata Kuliah')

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
                 Mata Kuliah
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

<!-- FORM TAMBAH -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header-soft d-flex align-items-center">
        <i class="bi bi-plus-circle me-2" style="color: #2a5298; font-size: 20px;"></i>
        <span style="font-weight: 600; color: #1a2a6c;">Tambah Mata Kuliah</span>
    </div>
    <div class="card-body">
        <form method="POST" action="/matakuliah">
            @csrf

            <div class="row g-3">
                <div class="col-md-3">
                    <input
                        type="text"
                        name="nama_matakuliah"
                        class="form-control"
                        placeholder="Nama Mata Kuliah"
                        required>
                </div>

                <div class="col-md-1">
                    <input
                        type="number"
                        name="sks"
                        class="form-control"
                        placeholder="SKS"
                        min="1"
                        max="6"
                        required>
                </div>

                <div class="col-md-2">
                    <input
                        type="text"
                        name="nama_dosen"
                        class="form-control"
                        placeholder="Nama Dosen"
                        required>
                </div>

                <div class="col-md-2">
                    <select
                        name="hari"
                        class="form-control"
                        required>
                        <option value="">Pilih Hari</option>
                        <option>Senin</option>
                        <option>Selasa</option>
                        <option>Rabu</option>
                        <option>Kamis</option>
                        <option>Jumat</option>
                        <option>Sabtu</option>
                        <option>Minggu</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <input
                        type="time"
                        name="jam"
                        class="form-control"
                        required>
                </div>

                <div class="col-md-2">
                    <input
                        type="text"
                        name="ruang_kelas"
                        class="form-control"
                        placeholder="Ruang"
                        required>
                </div>
            </div>

            <button class="btn btn-primary-soft mt-3">
                <i class="bi bi-plus-circle me-2"></i> Tambah Mata Kuliah
            </button>

        </form>
    </div>
</div>

<!-- TABEL DATA -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header-soft d-flex align-items-center">
        <i class="bi bi-table me-2" style="color: #2a5298; font-size: 20px;"></i>
        <span style="font-weight: 600; color: #1a2a6c;">Daftar Mata Kuliah</span>
        <span class="badge bg-primary-soft ms-2" style="background: #e8edf5; color: #2a5298;">
            {{ count($data) }} Data
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background: #f0f4f8;">
                    <tr>
                        <th class="py-3 px-4">Mata Kuliah</th>
                        <th class="py-3 px-4">SKS</th>
                        <th class="py-3 px-4">Dosen</th>
                        <th class="py-3 px-4">Hari</th>
                        <th class="py-3 px-4">Jam</th>
                        <th class="py-3 px-4">Ruang</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $mk)
                        <tr>
                            <td class="px-4 py-3 fw-semibold" style="color: #1a2a6c;">
                                {{ $mk->nama_matakuliah }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="badge" style="background: #e8edf5; color: #2a5298;">
                                    {{ $mk->sks }} SKS
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ $mk->nama_dosen }}</td>
                            <td class="px-4 py-3">{{ $mk->hari }}</td>
                            <td class="px-4 py-3">{{ $mk->jam }}</td>
                            <td class="px-4 py-3">{{ $mk->ruang_kelas }}</td>
                            <td class="px-4 py-3 text-center">
                                <a href="/matakuliah/{{ $mk->id }}/edit"
                                   class="btn btn-sm px-3 me-1"
                                   style="background: #2a5298; color: white; border-radius: 8px;">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="/matakuliah/{{ $mk->id }}"
                                      method="POST"
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm px-3"
                                            style="background: #dc3545; color: white; border-radius: 8px;"
                                            onclick="return confirm('Yakin hapus data ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox" style="font-size: 40px; display: block; margin-bottom: 10px;"></i>
                                Belum ada mata kuliah
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection