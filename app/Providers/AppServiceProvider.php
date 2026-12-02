<?php

namespace App\Providers;

// use App\Listeners\SendLoginConfirmationNotification;
// use Illuminate\Auth\Events\Login;
// use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Listener Login lama dinonaktifkan agar tidak mengirim email ganda
        // bersama LoginBaruMail (lihat GoogleAuthController).
        // Auto-discovery event juga dimatikan di bootstrap/app.php (withEvents(discover: false)).
        // Event::listen(Login::class, SendLoginConfirmationNotification::class);
    }
}
