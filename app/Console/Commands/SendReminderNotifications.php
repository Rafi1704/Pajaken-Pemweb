<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reminder;
use App\Models\Notification;
use Carbon\Carbon;

class SendReminderNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send tax due date reminder notifications to users based on their settings.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for reminders to send...');

        // Ambil semua pengingat yang tanggalnya adalah hari ini
        $reminders = Reminder::with('user', 'vehicle')
            ->whereDate('tanggal', Carbon::today())
            ->get();

        if ($reminders->isEmpty()) {
            $this->info('No reminders to send today.');
            return;
        }

        foreach ($reminders as $reminder) {
            $vehicle = $reminder->vehicle;
            $user = $reminder->user;

            Notification::createReminderNotification($user, $vehicle);

            $this->info("Sent reminder to user #{$user->id} for vehicle {$vehicle->no_polisi}.");
        }

        $this->info('All reminders for today have been sent.');
    }
}
