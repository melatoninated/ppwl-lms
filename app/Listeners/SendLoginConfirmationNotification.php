<?php

namespace App\Listeners;

use App\Mail\LoginConfirmationMail;
use App\Models\User;
use App\Notifications\LoginNotification;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Mail;

class SendLoginConfirmationNotification
{
    public function handle(Login $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        $user = $event->user;

        $loginTime = now()->format('d-m-Y H:i:s');

        // Mengirim email melalui queue
        Mail::to($user->email)->queue(
            new LoginConfirmationMail(
                $user->name,
                $loginTime
            )
        );

        // Menyimpan notifikasi ke database
        $user->notify(
            new LoginNotification($loginTime)
        );
    }
}