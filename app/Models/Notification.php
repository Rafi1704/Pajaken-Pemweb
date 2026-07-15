<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'action_url',
        'action_text',
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    /**
     * Membuat notifikasi pengingat jatuh tempo secara terpusat.
     *
     * @param \App\Models\User $user
     * @param \App\Models\Vehicle $vehicle
     * @return self
     */
    public static function createReminderNotification(User $user, Vehicle $vehicle): self
    {
        $dueDate = Carbon::parse($vehicle->tanggal_pajak);
        $daysLeft = Carbon::today()->diffInDays($dueDate, false);

        // Logika pembuatan pesan yang disempurnakan
        $message = "Pajak kendaraan {$vehicle->no_polisi} akan jatuh tempo dalam {$daysLeft} hari ({$dueDate->translatedFormat('d M Y')}).";
        if ($daysLeft === 1) {
            $message = "Pajak kendaraan {$vehicle->no_polisi} akan jatuh tempo besok ({$dueDate->translatedFormat('d M Y')}).";
        } elseif ($daysLeft === 0) {
            $message = "Pajak kendaraan {$vehicle->no_polisi} jatuh tempo hari ini. Segera lakukan pembayaran.";
        } elseif ($daysLeft < 0) {
            $daysOverdue = abs($daysLeft);
            $message = "Pajak kendaraan {$vehicle->no_polisi} telah lewat jatuh tempo selama {$daysOverdue} hari. Segera lakukan pembayaran.";
        }

        // Tentukan tipe notifikasi
        $notificationType = $daysLeft < 0 ? 'masalah' : 'jatuh_tempo';

        return self::create([
            'user_id' => $user->id,
            'type' => $notificationType,
            'title' => 'Pengingat Jatuh Tempo Pajak',
            'message' => $message,
            'action_url' => route('payment', ['plat' => $vehicle->no_polisi]),
            'action_text' => 'Bayar Sekarang',
        ]);
    }
}
