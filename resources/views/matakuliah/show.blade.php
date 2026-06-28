@extends('layouts.app')

@section('content')

<div class="card border-0 shadow">

    <div class="card-body p-5">

        <div class="text-center">

            <div
                style="
                width:120px;
                height:120px;
                background:#eef2ff;
                border-radius:50%;
                display:flex;
                align-items:center;
                justify-content:center;
                margin:auto;
                font-size:50px">

                📚

            </div>

            <h2 class="mt-3">

                {{ $matakuliah->nama_matakuliah }}

            </h2>

        </div>

        <hr>

        <form
            action="/matakuliah/{{ $matakuliah->id }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>Nama Mata Kuliah</label>

                    <input
                        id="nama"
                        type="text"
                        name="nama_matakuliah"
                        value="{{ $matakuliah->nama_matakuliah }}"
                        class="form-control"
                        readonly>

                </div>

                <div class="col-md-6 mb-3">

                    <label>SKS</label>

                    <input
                        id="sks"
                        type="number"
                        name="sks"
                        value="{{ $matakuliah->sks }}"
                        class="form-control"
                        readonly>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Dosen</label>

                    <input
                        id="dosen"
                        type="text"
                        name="nama_dosen"
                        value="{{ $matakuliah->nama_dosen }}"
                        class="form-control"
                        readonly>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Hari</label>

                    <input
                        id="hari"
                        type="text"
                        name="hari"
                        value="{{ $matakuliah->hari }}"
                        class="form-control"
                        readonly>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Jam</label>

                    <input
                        id="jam"
                        type="text"
                        name="jam"
                        value="{{ $matakuliah->jam }}"
                        class="form-control"
                        readonly>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Ruang</label>

                    <input
                        id="ruang"
                        type="text"
                        name="ruang_kelas"
                        value="{{ $matakuliah->ruang_kelas }}"
                        class="form-control"
                        readonly>

                </div>

            </div>

            <button
                type="button"
                id="editBtn"
                class="btn btn-primary">

                Edit

            </button>

        </form>

    </div>

</div>

<script>

let editMode = false;

document
.getElementById('editBtn')
.addEventListener('click', function(){

    if(!editMode){

        document
        .querySelectorAll('input')
        .forEach(el => {

            el.removeAttribute('readonly');

        });

        this.innerHTML = 'Simpan';

        this.type = 'submit';

        editMode = true;
    }

});

</script>

@endsection