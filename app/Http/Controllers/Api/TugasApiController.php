<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use Illuminate\Http\Request;

class TugasApiController extends Controller
{
    public function index()
    {
        return response()->json(
            Tugas::all()
        );
    }

    public function store(Request $request)
    {
        $tugas = Tugas::create($request->all());

        return response()->json([
            'message' => 'Data berhasil ditambah',
            'data' => $tugas
        ]);
    }

    public function show($id)
    {
        return response()->json(
            Tugas::findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $tugas = Tugas::findOrFail($id);

        $tugas->update($request->all());

        return response()->json([
            'message' => 'Data berhasil diupdate'
        ]);
    }

    public function destroy($id)
    {
        Tugas::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}