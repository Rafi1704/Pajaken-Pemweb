<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Vehicle;
use App\Models\Notification;
use App\Models\Payment;

class TaxController extends Controller
{

    public function taxCheck()
    {
        return view('tax-check.index');
    }

    public function cekpajak(Request $request)
    {
        $plat = $request->query('plat', '');

        if (empty($plat)) {
            return response('tidak_ada');
        }

        $kendaraan = Vehicle::where('no_polisi', $plat)->first();

        if ($kendaraan) {
            return response('ada');
        } else {
            return response('tidak_ada');
        }
    }

    public function vehicleList(Request $request)
    {
        $plat = strtoupper(trim($request->plat));

        $kendaraan = Vehicle::where('no_polisi', $plat)->first();

        return view('tax-check.vehicle-list', [
            'kendaraan' => $kendaraan,
        ]);
    }

    public function payment(Request $request)
{
    // Ambil plat dari URL
    $plat = $request->query('plat');

    // Cari kendaraan di database
    $kendaraan = Vehicle::where('no_polisi', $plat)->first();

    // Kalau tidak ada, redirect ke halaman cek pajak dengan error
    if (!$kendaraan) {
        return redirect()->route('tax-check')->with('error', 'Kendaraan tidak ditemukan.');
    }

    // Simpan plat ke session untuk proses payment
    $request->session()->put('plat', $kendaraan->no_polisi);

    // Biaya admin dan swdkllj sekarang diambil dari database,
    // pastikan Anda sudah mengisinya. Jika belum, Anda bisa
    // menggunakan nilai fallback di view atau di sini.

    // Hitung total bayar
    $totalBayar = $kendaraan->tax_amount +
                  $kendaraan->admin_fee +
                  $kendaraan->swdkllj +
                  $kendaraan->penalty; // Nama kolom dari migrasi

    return view('tax-check.payment', [
        'kendaraan' => $kendaraan,
        'totalBayar' => $totalBayar,
    ]);
}

    public function processPayment(Request $request)
    {
        $request->validate([
            'plat' => 'required|string',
            'bank' => 'required|string'
        ]);

        $kendaraan = Vehicle::where('no_polisi', $request->plat)->first();

        if (!$kendaraan) {
            return response()->json([
                'success' => false,
                'message' => 'Kendaraan tidak ditemukan'
            ]);
        }

        // Hitung total bayar menggunakan nama kolom yang benar dari database
        $totalBayar = $kendaraan->tax_amount + $kendaraan->admin_fee + $kendaraan->swdkllj + $kendaraan->penalty;

        $pembayaran = Payment::create([
            'user_id' => Auth::id() ?? 1,
            'vehicle_id' => $kendaraan->id,
            'total_pajak' => $kendaraan->tax_amount, // dari vehicles.tax_amount
            'biaya_admin' => $kendaraan->admin_fee,  // dari vehicles.admin_fee
            'swdkllj' => $kendaraan->swdkllj,      // dari vehicles.swdkllj
            'denda' => $kendaraan->penalty,        // dari vehicles.penalty
            'total_bayar' => $totalBayar,
            'bank' => $request->bank,
            'status' => 'success',
        ]);

        // Buat notifikasi untuk user
        Notification::create([
            'user_id' => Auth::id() ?? 1,
            'type' => 'selesai', // Tipe 'selesai' untuk pembayaran berhasil
            'title' => 'Pembayaran Berhasil',
            'message' => 'Pembayaran pajak untuk kendaraan ' . $kendaraan->no_polisi . ' telah berhasil dikonfirmasi.',
            'action_url' => route('vehicles.index'), // Arahkan ke daftar kendaraan
            'action_text' => 'Lihat Kendaraan',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil!',
            'data' => $pembayaran
        ]);
    }

    public function paymentSuccess()
    {
        return view('tax-check.payment-success');
    }

}