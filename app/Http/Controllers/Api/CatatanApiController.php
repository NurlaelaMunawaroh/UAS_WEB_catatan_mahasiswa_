<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Catatan;
use Illuminate\Http\Request;

class CatatanApiController extends Controller
{
    public function index()
    {
        return response()->json(
            Catatan::all()
        );
    }

    public function store(Request $request)
    {
        $catatan = Catatan::create($request->all());

        return response()->json([
            'message' => 'Catatan berhasil ditambah',
            'data' => $catatan
        ]);
    }

    public function show($id)
    {
        return response()->json(
            Catatan::findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $catatan = Catatan::findOrFail($id);

        $catatan->update($request->all());

        return response()->json([
            'message' => 'Catatan berhasil diupdate'
        ]);
    }

    public function destroy($id)
    {
        Catatan::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Catatan berhasil dihapus'
        ]);
    }
}