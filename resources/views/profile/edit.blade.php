@extends('layouts.app')

@section('title', 'Profil Mahasiswa')

@section('content')

<div class="container">

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        
        <!-- HEADER CARD DENGAN LOGO -->
        <div class="p-4" 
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
                        Profil Mahasiswa
                    </h2>
                </div>
            </div>
        </div>

        <div class="card-body p-5">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> 
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form
                id="profileForm"
                method="POST"
                action="{{ route('profile.update') }}"
                enctype="multipart/form-data">

                @csrf
                @method('PATCH')

                <div class="row">

                    <!-- FOTO PROFIL -->
                    <div class="col-md-4 text-center">

                        @if($user->foto)
                            <img
                                id="previewFoto"
                                src="{{ asset('storage/'.$user->foto) }}"
                                class="rounded-circle shadow"
                                width="200"
                                height="200"
                                style="
                                    object-fit:cover;
                                    cursor:pointer;
                                    border:4px solid #2a5298;
                                    transition: all 0.3s ease;
                                "
                                onmouseover="this.style.borderColor='#1a2a6c'"
                                onmouseout="this.style.borderColor='#2a5298'">
                        @else
                            <img
                                id="previewFoto"
                                src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=200&background=2a5298&color=fff&bold=true"
                                class="rounded-circle shadow"
                                width="200"
                                height="200"
                                style="
                                    object-fit:cover;
                                    cursor:pointer;
                                    border:4px solid #2a5298;
                                    transition: all 0.3s ease;
                                "
                                onmouseover="this.style.borderColor='#1a2a6c'"
                                onmouseout="this.style.borderColor='#2a5298'">
                        @endif

                        <!-- INPUT FILE TERSEMBUNYI -->
                        <input
                            type="file"
                            id="foto"
                            name="foto"
                            accept=".jpg,.jpeg,.png"
                            style="display:none;"
                            disabled>

                        <div class="mt-3">
                            <small class="text-muted" id="fotoHint">
                                <i class="bi bi-info-circle"></i> Klik foto untuk mengganti
                            </small>
                        </div>

                        <!-- NAMA DAN JURUSAN -->
                        <div class="mt-4">

                            <h4
                                id="previewNama"
                                class="fw-bold"
                                style="color: #1a2a6c;">
                                {{ $user->name }}
                            </h4>

                            <p
                                id="previewJurusan"
                                class="text-muted">
                                <i class="bi bi-mortarboard-fill me-1"></i>
                                {{ $user->jurusan ?? 'Belum Mengisi Jurusan' }}
                            </p>

                            <p class="text-muted small">
                                <i class="bi bi-envelope me-1"></i> {{ $user->email }}
                            </p>

                        </div>

                    </div>

                    <!-- DATA PROFIL -->
                    <div class="col-md-8">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-person me-1" style="color: #2a5298;"></i> Nama Lengkap
                                </label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name', $user->name) }}"
                                    readonly
                                    style="background: #f8f9fa;"
                                    onkeyup="document.getElementById('previewNama').innerText=this.value">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-hash me-1" style="color: #2a5298;"></i> NIM
                                </label>
                                <input
                                    type="text"
                                    id="nim"
                                    name="nim"
                                    class="form-control"
                                    value="{{ old('nim', $user->nim) }}"
                                    readonly
                                    style="background: #f8f9fa;">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-envelope me-1" style="color: #2a5298;"></i> Email
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control"
                                    value="{{ old('email', $user->email) }}"
                                    readonly
                                    style="background: #f8f9fa;">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-mortarboard me-1" style="color: #2a5298;"></i> Jurusan
                                </label>
                                <input
                                    type="text"
                                    id="jurusan"
                                    name="jurusan"
                                    class="form-control"
                                    value="{{ old('jurusan', $user->jurusan) }}"
                                    readonly
                                    style="background: #f8f9fa;"
                                    onkeyup="document.getElementById('previewJurusan').innerText=this.value">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-list-ol me-1" style="color: #2a5298;"></i> Semester
                                </label>
                                <input
                                    type="number"
                                    id="semester"
                                    name="semester"
                                    class="form-control"
                                    value="{{ old('semester', $user->semester) }}"
                                    readonly
                                    style="background: #f8f9fa;">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-calendar me-1" style="color: #2a5298;"></i> Angkatan
                                </label>
                                <input
                                    type="text"
                                    id="angkatan"
                                    name="angkatan"
                                    class="form-control"
                                    value="{{ old('angkatan', $user->angkatan) }}"
                                    readonly
                                    style="background: #f8f9fa;">
                            </div>

                        </div>

                        <hr class="my-4">

                        <div class="d-flex gap-3">
                            <button
                                type="button"
                                id="btnEdit"
                                class="btn px-4 py-2"
                                style="background: #2a5298; color: white; border-radius: 12px; font-weight: 600; transition: all 0.3s ease;"
                                onmouseover="this.style.background='#1a2a6c'"
                                onmouseout="this.style.background='#2a5298'">
                                <i class="bi bi-pencil-square me-2"></i> Edit Profil
                            </button>

                            <button
                                type="submit"
                                id="btnSave"
                                class="btn px-4 py-2 d-none"
                                style="background: #28a745; color: white; border-radius: 12px; font-weight: 600; transition: all 0.3s ease;"
                                onmouseover="this.style.background='#1e7e34'"
                                onmouseout="this.style.background='#28a745'">
                                <i class="bi bi-save me-2"></i> Simpan Profil
                            </button>
                        </div>

                    </div>

                </div>

            </form>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    let fotoInput = document.getElementById('foto');
    let previewFoto = document.getElementById('previewFoto');

    let btnEdit = document.getElementById('btnEdit');
    let btnSave = document.getElementById('btnSave');

    let fields = ['name', 'nim', 'email', 'jurusan', 'semester', 'angkatan'];

    // Klik foto buka galeri
    previewFoto.addEventListener('click', function() {
        if (!fotoInput.disabled) {
            fotoInput.click();
        }
    });

    // Preview foto langsung
    fotoInput.addEventListener('change', function(e) {
        let file = e.target.files[0];
        if (file) {
            previewFoto.src = URL.createObjectURL(file);
        }
    });

    // Aktifkan mode edit
    btnEdit.addEventListener('click', function() {
        fields.forEach(function(id) {
            let el = document.getElementById(id);
            el.removeAttribute('readonly');
            el.style.background = '#ffffff';
            el.style.borderColor = '#2a5298';
        });

        fotoInput.disabled = false;
        document.getElementById('fotoHint').innerHTML = '<i class="bi bi-info-circle"></i> Klik foto untuk ganti';

        btnEdit.classList.add('d-none');
        btnSave.classList.remove('d-none');
    });

});
</script>

@endsection