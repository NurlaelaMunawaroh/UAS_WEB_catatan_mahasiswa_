<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Tugas;
use App\Models\Materi;
use App\Models\Catatan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMatkul = MataKuliah::where(
            'user_id',
            auth()->id()
        )->count();

        $totalTugas = Tugas::where(
            'user_id',
            auth()->id()
        )->count();

        $totalMateri = Materi::where(
            'user_id',
            auth()->id()
        )->count();

        $totalCatatan = Catatan::where(
            'user_id',
            auth()->id()
        )->count();

        $matkulTerbaru = MataKuliah::where(
            'user_id',
            auth()->id()
        )
        ->latest()
        ->take(5)
        ->get();

        $tugasTerbaru = Tugas::where(
            'user_id',
            auth()->id()
        )
        ->latest()
        ->take(5)
        ->get();

        $materiTerbaru = Materi::where(
            'user_id',
            auth()->id()
        )
        ->latest()
        ->take(5)
        ->get();

        $catatanTerbaru = Catatan::where(
            'user_id',
            auth()->id()
        )
        ->latest()
        ->take(5)
        ->get();

        return view('dashboard', [
            'totalMatkul' => $totalMatkul,
            'totalTugas' => $totalTugas,
            'totalMateri' => $totalMateri,
            'totalCatatan' => $totalCatatan,

            'matkulTerbaru' => $matkulTerbaru,
            'tugasTerbaru' => $tugasTerbaru,
            'materiTerbaru' => $materiTerbaru,
            'catatanTerbaru' => $catatanTerbaru,
        ]);
    }
}