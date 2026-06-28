<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index()
    {
        $data = Tugas::where(
            'user_id',
            auth()->id()
        )
        ->latest()
        ->get();

        $matakuliah = MataKuliah::where(
            'user_id',
            auth()->id()
        )->get();

        return view(
            'tugas.index',
            compact(
                'data',
                'matakuliah'
            )
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'nama_matakuliah' => 'required',

            'judul_tugas' => 'required',

            'deadline' => 'required|date',

        ]);

        Tugas::create([

            'user_id' => auth()->id(),

            'nama_matakuliah' => $request->nama_matakuliah,

            'judul_tugas' => $request->judul_tugas,

            'deskripsi' => $request->deskripsi,

            'deadline' => $request->deadline,

            'status' => 'belum selesai'

        ]);

        return back()->with(
            'success',
            'Tugas berhasil ditambahkan'
        );
    }

    public function update(Request $request, $id)
    {
        $tugas = Tugas::where(
            'user_id',
            auth()->id()
        )->findOrFail($id);

        $tugas->update([
            'status' => $request->status
        ]);

        return back()->with(
            'success',
            'Status berhasil diubah'
        );
    }

    public function destroy($id)
    {
        $tugas = Tugas::where(
            'user_id',
            auth()->id()
        )->findOrFail($id);

        $tugas->delete();

        return back()->with(
            'success',
            'Tugas berhasil dihapus'
        );
    }
}