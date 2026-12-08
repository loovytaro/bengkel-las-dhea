<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Galeri;
use App\Models\Aktivitas;

class DashboardController extends Controller
{
    //
    public function index()
    {
        $totalLayanan = Layanan::count();
        $totalGaleri = Galeri::count();

        $queryAktivitas = Aktivitas::latest();

        // Sembunyikan aktivitas khusus Pemilik dari Admin
        if (session('admin_role') === 'admin') {
            $queryAktivitas->whereNot(function ($query) {
                $query->where('aktivitas', 'like', '%Profil perusahaan%')
                    ->orWhere('detail', 'like', '%Profil perusahaan%')
                    ->orWhere('aktivitas', 'like', '%Pengguna%')
                    ->orWhere('detail', 'like', '%Pengguna%');
            });
        }

        $aktivitas = $queryAktivitas
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'totalLayanan',
            'totalGaleri',
            'aktivitas'
        ));
    }
}
