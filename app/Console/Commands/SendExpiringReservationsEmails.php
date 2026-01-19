<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\Reservation;
use App\Mail\ReservationExpireBientot;
use Illuminate\Support\Facades\Mail;

class SendExpiringReservationsEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-expiring-reservations-emails';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
{
    $reservations = Reservation::with(['user', 'livre'])
        ->where('statut', 'validee')
        ->whereDate('date_fin', '=', now()->addDays(2))
        ->get();

    foreach ($reservations as $reservation) {
        if ($reservation->user->email_notifications) {
            Mail::to($reservation->user->email)
                ->send(new ReservationExpireBientot($reservation));
        }
    }

    return Command::SUCCESS;
}
}
