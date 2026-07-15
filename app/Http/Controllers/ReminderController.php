<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Reminder;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use App\Models\Vehicle;
use Carbon\Carbon;

class ReminderController extends Controller
{
    private function getUser()
    {
        // Middleware 'auth' sudah memastikan user selalu ada.
        return Auth::user();
    }

    public function index()
    {
        $user = $this->getUser();

        // Cari model Nik berdasarkan kolom 'nik' di user, lalu ambil vehicles-nya.
        $nikModel = \App\Models\Nik::where('nik', $user->nik)->first();
        $vehicles = $nikModel ? $nikModel->vehicles : collect();

        // Ambil data pengingat
        $reminders = Reminder::where('user_id', $user->id)->with('vehicle')->get();

        return view('reminder.index', compact('vehicles', 'reminders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'tanggal' => 'required|date',
            'reminder_type' => 'required|in:3,7,30'
        ]);

        $user = $this->getUser();

        $reminder = Reminder::updateOrCreate(
            // Cari pengingat hanya berdasarkan user dan kendaraan.
            // Ini memastikan setiap kendaraan hanya punya satu baris pengingat per user.
            [
                'user_id' => $user->id,
                'vehicle_id' => $request->vehicle_id,
            ],
            [
                'reminder_type' => $request->reminder_type, // Update tipe dan tanggalnya
                'tanggal' => $request->tanggal,
            ]
        );

        // Periksa apakah tanggal pengingat yang baru saja diatur adalah hari ini.
        // Jika ya, kirim notifikasi sekarang juga.
        $reminderDate = Carbon::parse($request->tanggal);

        if ($reminderDate->isSameDay(Carbon::today())) {
            $vehicle = Vehicle::find($reminder->vehicle_id);
            Notification::createReminderNotification($user, $vehicle);
        }

        return back()->with('success', 'Pengingat berhasil disimpan!');
    }
}
