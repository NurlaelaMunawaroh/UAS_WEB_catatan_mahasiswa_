<?php

namespace App\Http\Controllers;

use App\Models\Catatan;
use Illuminate\Http\Request;

class CatatanController extends Controller
{
    /**
     * TAMPILKAN SEMUA CATATAN USER
     */
    public function index()
    {
        $data = Catatan::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('catatan.index', compact('data'));
    }

    /**
     * SIMPAN CATATAN BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi_catatan' => 'required'
        ]);

        Catatan::create([
            'user_id' => auth()->id(),
            'judul' => $request->judul,
            'isi_catatan' => $request->isi_catatan
        ]);

        return redirect()->back()->with('success', 'Catatan berhasil disimpan');
    }

    /**
     * EDIT FORM (OPTIONAL)
     */
    public function edit($id)
    {
        $catatan = Catatan::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('catatan.edit', compact('catatan'));
    }

    /**
     * UPDATE CATATAN
     */
    public function update(Request $request, $id)
    {
        $catatan = Catatan::where('user_id', auth()->id())
            ->findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'isi_catatan' => 'required'
        ]);

        $catatan->update([
            'judul' => $request->judul,
            'isi_catatan' => $request->isi_catatan
        ]);

        return redirect()->back()->with('success', 'Catatan berhasil diupdate');
    }

    /**
     * HAPUS CATATAN
     */
    public function destroy($id)
    {
        $catatan = Catatan::where('user_id', auth()->id())
            ->findOrFail($id);

        $catatan->delete();

        return redirect()->back()->with('success', 'Catatan berhasil dihapus');
    }
}