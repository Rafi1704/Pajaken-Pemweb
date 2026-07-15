<?php

namespace App\Http\Controllers;

use App\Models\Nik;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // Dapatkan user yang sedang login. Middleware 'auth' sudah memastikan user ada.
        $user = Auth::user();

        // Cari model Nik berdasarkan kolom 'nik' di user.
        $nikModel = Nik::where('nik', $user->nik)->first();

        // Jika nik tidak ditemukan, tidak ada kendaraan yang bisa ditampilkan.
        if (!$nikModel) {
            return view('homepage.index', [
                'title' => 'Beranda',
                'totalKendaraan' => 0,
                'pajakJatuhTempo' => 0
            ]);
        }

        // Total kendaraan
        $totalKendaraan = $nikModel->vehicles()->count();

        // Pajak jatuh tempo (H-30)
        $pajakJatuhTempo = $nikModel->vehicles()
            ->where('tanggal_pajak', '<=', now()->addDays(30))
            ->where('tanggal_pajak', '>=', now()->startOfDay()) // Hanya yang akan datang, bukan yang sudah lewat
            ->count();

        return view('homepage.index', [
            'title' => 'Beranda',
            'totalKendaraan' => $totalKendaraan,
            'pajakJatuhTempo' => $pajakJatuhTempo
        ]);
    }
}
