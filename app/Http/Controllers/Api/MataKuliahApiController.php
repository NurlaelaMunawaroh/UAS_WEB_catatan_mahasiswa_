<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use App\Helpers\ApiResponse;

class MataKuliahApiController extends Controller
{
    public function index()
    {
        $data = MataKuliah::all();

        return ApiResponse::success(
            $data,
            'Data mata kuliah berhasil diambil'
        );
    }

    public function store(Request $request)
    {
        $data = MataKuliah::create($request->all());

        return ApiResponse::success(
            $data,
            'Mata kuliah berhasil ditambahkan',
            201
        );
    }

    public function show($id)
    {
        $data = MataKuliah::find($id);

        if (!$data) {
            return ApiResponse::error(
                'Data tidak ditemukan',
                null,
                404
            );
        }

        return ApiResponse::success(
            $data,
            'Detail mata kuliah berhasil diambil'
        );
    }

    public function update(Request $request, $id)
    {
        $data = MataKuliah::find($id);

        if (!$data) {
            return ApiResponse::error(
                'Data tidak ditemukan',
                null,
                404
            );
        }

        $data->update($request->all());

        return ApiResponse::success(
            $data,
            'Data mata kuliah berhasil diupdate'
        );
    }

    public function destroy($id)
    {
        $data = MataKuliah::find($id);

        if (!$data) {
            return ApiResponse::error(
                'Data tidak ditemukan',
                null,
                404
            );
        }

        $data->delete();

        return ApiResponse::success(
            null,
            'Data mata kuliah berhasil dihapus'
        );
    }
}