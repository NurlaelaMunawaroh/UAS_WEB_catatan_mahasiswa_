<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataKuliah;

class MataKuliahController extends Controller
{
    public function index()
    {
        $data = MataKuliah::where(
            'user_id',
            auth()->id()
        )->latest()->get();

        return view(
            'matakuliah.index',
            compact('data')
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'nama_matakuliah' => 'required',

            'sks' => 'required',

            'nama_dosen' => 'required',

            'hari' => 'required',

            'jam' => 'required',

            'ruang_kelas' => 'required',

        ]);

        MataKuliah::create([

            'user_id' => auth()->id(),

            'nama_matakuliah' => $request->nama_matakuliah,

            'sks' => $request->sks,

            'nama_dosen' => $request->nama_dosen,

            'hari' => $request->hari,

            'jam' => $request->jam,

            'ruang_kelas' => $request->ruang_kelas,

        ]);

        return redirect('/matakuliah')
            ->with(
                'success',
                'Mata Kuliah berhasil ditambahkan'
            );
    }

    public function edit($id)
    {
        $matakuliah = MataKuliah::findOrFail($id);

        return view(
            'matakuliah.edit',
            compact('matakuliah')
        );
    }

    public function update(
        Request $request,
        $id
    ) {

        $matakuliah = MataKuliah::findOrFail($id);

        $matakuliah->update([

            'nama_matakuliah' => $request->nama_matakuliah,

            'sks' => $request->sks,

            'nama_dosen' => $request->nama_dosen,

            'hari' => $request->hari,

            'jam' => $request->jam,

            'ruang_kelas' => $request->ruang_kelas,

        ]);

        return redirect('/matakuliah')
            ->with(
                'success',
                'Data berhasil diupdate'
            );
    }

    public function destroy($id)
    {
        MataKuliah::findOrFail($id)
            ->delete();

        return redirect('/matakuliah')
            ->with(
                'success',
                'Data berhasil dihapus'
            );
    }
}