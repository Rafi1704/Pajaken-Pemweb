<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Nik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehicleController extends Controller
{
    /**
     * Mendapatkan user yang sedang login atau user default untuk development.
     */
    private function getUser()
    {
        return Auth::user();
    }

    /**
     * Mendapatkan atau membuat model Nik berdasarkan user yang login.
     */
    private function getNikModel()
    {
        $user = $this->getUser();
        if (!$user || !$user->nik) {
            return null;
        }
        // Cari NIK, jika tidak ada, buat baru dengan data dari user.
        return Nik::firstOrCreate(['nik' => $user->nik], ['nama' => $user->name]);
    }

    // Index - Menampilkan daftar kendaraan dengan fitur pencarian
    public function index(Request $request)
    {
        $nikModel = $this->getNikModel();
        if (!$nikModel) {
            return view('vehicle.index', ['vehicles' => collect()]);
        }

        $searchQuery = $request->input('cari');
        $query = $nikModel->vehicles();

        if ($searchQuery) {
            $query->where('no_polisi', 'LIKE', '%' . $searchQuery . '%');
        }

        $vehicles = $query->orderBy('no_polisi', 'ASC')->get();

        return view('vehicle.index', compact('vehicles'));
    }

    // Create - Menampilkan form tambah kendaraan
    public function create()
    {
        return view('vehicle.create');
    }

    // Store - Menyimpan data kendaraan baru
    public function store(Request $request)
    {
        $nikModel = $this->getNikModel();
        if (!$nikModel) {
            return redirect()->back()->withErrors(['msg' => 'Data NIK pengguna tidak ditemukan. Harap lengkapi profil Anda.']);
        }

        // Validasi input
        $validated = $request->validate([
            'no_polisi' => 'required|string|max:20|unique:vehicles,no_polisi',
            'jenis' => 'required|string|max:50',
            'merk' => 'required|string|max:50',
            'no_rangka' => 'nullable|string|max:50',
            'no_mesin' => 'nullable|string|max:50',
            'bahan_bakar' => 'nullable|string|max:30',
            'model' => 'nullable|string|max:50',
            'tahun' => 'nullable|integer|min:1980|max:' . date('Y'),
            'warna' => 'nullable|string|max:30',
            'tanggal_pajak' => 'required|date',
        ]);

        // Hubungkan dengan nik_id yang benar
        $validated['nik_id'] = $nikModel->id;
        Vehicle::create($validated);

        return redirect()->route('vehicles.index')
            ->with('success', 'Kendaraan berhasil ditambahkan!');
    }

    // Edit - Menampilkan form edit kendaraan
    public function edit($id)
    {
        $nikModel = $this->getNikModel();
        if (!$nikModel) {
            abort(404); // Atau redirect dengan error
        }

        $vehicle = $nikModel->vehicles()->findOrFail($id);
        return view('vehicle.edit', compact('vehicle'));
    }

    // Update - Mengupdate data kendaraan
    public function update(Request $request, $id)
    {
        $nikModel = $this->getNikModel();
        $vehicle = $nikModel ? $nikModel->vehicles()->findOrFail($id) : abort(404);
        
        $validated = $request->validate([
            'no_polisi' => 'required|string|max:20|unique:vehicles,no_polisi,' . $id,
            'jenis' => 'required|string|max:50',
            'merk' => 'required|string|max:50',
            'no_rangka' => 'nullable|string|max:50',
            'no_mesin' => 'nullable|string|max:50',
            'bahan_bakar' => 'nullable|string|max:30',
            'model' => 'nullable|string|max:50',
            'tahun' => 'nullable|integer|min:1980|max:' . date('Y'),
            'warna' => 'nullable|string|max:30',
            'tanggal_pajak' => 'required|date',
        ]);

        $vehicle->update($validated);

        return redirect()->route('vehicles.index')
            ->with('success', 'Kendaraan berhasil diupdate!');
    }

    // Destroy - Menghapus data kendaraan
    public function destroy($id)
    {
        $nikModel = $this->getNikModel();
        if (!$nikModel) {
            abort(404);
        }

        $vehicle = $nikModel->vehicles()->findOrFail($id);
        $vehicle->delete();

        return redirect()->route('vehicles.index')
            ->with('success', 'Kendaraan berhasil dihapus!');
    }
}