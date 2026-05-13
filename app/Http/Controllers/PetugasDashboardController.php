<?php

namespace App\Http\Controllers;

use App\Models\Lansia;

class PetugasDashboardController extends Controller
{
    public function index()
    {
        $total = Lansia::count();

        $dikonfirmasi = Lansia::where(
            'status',
            'dikonfirmasi'
        )->count();

        $menunggu = Lansia::where(
            'status',
            'menunggu'
        )->count();

        $ditolak = Lansia::where(
            'status',
            'ditolak'
        )->count();

        $meninggal = Lansia::where(
            'status',
            'meninggal'
        )->count();

        $lansias = Lansia::latest()->get();

        return view(
            'petugas.dashboard',
            compact(
                'total',
                'dikonfirmasi',
                'menunggu',
                'ditolak',
                'meninggal',
                'lansias'
            )
        );
    }
}