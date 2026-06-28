<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    /**
     * TAMPIL DATA
     */
    public function index()
    {
        $data = Materi::where(
            'user_id',
            auth()->id()
        )->latest()->get();

        $matakuliah = MataKuliah::where(
            'user_id',
            auth()->id()
        )->get();

        return view(
            'materi.index',
            compact(
                'data',
                'matakuliah'
            )
        );
    }

    /**
     * SIMPAN MATERI
     */
    public function store(Request $request)
    {
        $request->validate([
            'mata_kuliah_id' => 'required',
            'judul_materi'   => 'required',
            'file_materi'    => 'required|mimes:pdf|max:20480',
        ]);

        $mk = MataKuliah::findOrFail(
            $request->mata_kuliah_id
        );

        // Upload PDF
        $filePath = $request
            ->file('file_materi')
            ->store('materi', 'public');

        Materi::create([
            'user_id'         => auth()->id(),
            'mata_kuliah_id'  => $mk->id,
            'nama_matakuliah' => $mk->nama_matakuliah,
            'judul_materi'    => $request->judul_materi,
            'catatan'         => $request->catatan,
            'file_materi'     => $filePath,
        ]);

        return redirect('/materi')
            ->with(
                'success',
                'Materi berhasil ditambahkan'
            );
    }

    /**
     * FORM EDIT
     */
    public function edit($id)
    {
        $materi = Materi::findOrFail($id);

        $matakuliah = MataKuliah::where(
            'user_id',
            auth()->id()
        )->get();

        return view(
            'materi.edit',
            compact(
                'materi',
                'matakuliah'
            )
        );
    }

    /**
     * UPDATE
     */
    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $request->validate([
            'judul_materi' => 'required',
        ]);

        $data = [
            'judul_materi' => $request->judul_materi,
            'catatan'      => $request->catatan,
        ];

        if ($request->hasFile('file_materi')) {

            if (
                $materi->file_materi &&
                Storage::disk('public')->exists(
                    $materi->file_materi
                )
            ) {
                Storage::disk('public')
                    ->delete(
                        $materi->file_materi
                    );
            }

            $data['file_materi'] = $request
                ->file('file_materi')
                ->store(
                    'materi',
                    'public'
                );
        }

        $materi->update($data);

        return redirect('/materi')
            ->with(
                'success',
                'Materi berhasil diupdate'
            );
    }

    /**
     * HAPUS
     */
    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);

        if (
            $materi->file_materi &&
            Storage::disk('public')->exists(
                $materi->file_materi
            )
        ) {
            Storage::disk('public')
                ->delete(
                    $materi->file_materi
                );
        }

        $materi->delete();

        return redirect('/materi')
            ->with(
                'success',
                'Materi berhasil dihapus'
            );
    }

    /**
     * VIEW PDF
     */
    public function view($id)
    {
        $materi = Materi::findOrFail($id);

        return response()->file(
            storage_path(
                'app/public/' .
                $materi->file_materi
            )
        );
    }

    /**
     * DOWNLOAD PDF
     */
    public function download($id)
    {
        $materi = Materi::findOrFail($id);

        return response()->download(
            storage_path(
                'app/public/' .
                $materi->file_materi
            )
        );
    }
}