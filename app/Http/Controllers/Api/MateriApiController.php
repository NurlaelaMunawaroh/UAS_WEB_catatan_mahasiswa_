<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use Illuminate\Http\Request;

class MateriApiController extends Controller
{
    public function index()
    {
        return response()->json(
            Materi::all()
        );
    }

    public function store(Request $request)
    {
        $materi = Materi::create($request->all());

        return response()->json([
            'message' => 'Materi berhasil ditambah',
            'data' => $materi
        ]);
    }

    public function show($id)
    {
        return response()->json(
            Materi::findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $materi->update($request->all());

        return response()->json([
            'message' => 'Materi berhasil diupdate'
        ]);
    }

    public function destroy($id)
    {
        Materi::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Materi berhasil dihapus'
        ]);
    }
}