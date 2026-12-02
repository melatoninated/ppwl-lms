<?php

namespace App\Http\Controllers;

use App\Jobs\KirimEmailSelamatDatang;
use App\Mail\LoginBaruMail;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->with(['hd' => 'mail.ugm.ac.id'])
            ->redirect();
    }

    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')
            ->setHttpClient(new \GuzzleHttp\Client(['verify' => false]))
            ->user();
        } catch (Throwable $e) {
            Log::error('Google SSO gagal: ' . $e->getMessage());

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.']);
        }

        // Batasi agar hanya akun @mail.ugm.ac.id yang bisa login via SSO
        if (! str_ends_with(strtolower($googleUser->getEmail()), '@mail.ugm.ac.id')) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Akses ditolak. Login SSO hanya diperbolehkan untuk akun @mail.ugm.ac.id.']);
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        $userBaru = false;

        if (! $user) {
            $user = User::create([
                'name'              => $googleUser->getName(),
                'email'             => $googleUser->getEmail(),
                'google_id'         => $googleUser->getId(),
                'avatar'            => $googleUser->getAvatar(),
                'role'              => 'siswa',
                'email_verified_at' => now(),
            ]);
            $userBaru = true;
        } else {
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
            ]);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        // Kirim LoginBaruMail via queue setiap kali user login
        Mail::to($user->email)->queue(
            new LoginBaruMail($user, now()->format('d M Y, H:i:s'), $request->ip())
        );

        // Khusus user baru: kirim email selamat datang & notifikasi ke admin
        if ($userBaru) {
            KirimEmailSelamatDatang::dispatch($user);

            $admin = User::where('role', 'admin')->first();
            $admin?->notify(new UserBaruNotification($user));
        }

        return redirect()
            ->intended(route('dashboard'))
            ->with('status', 'Selamat datang, ' . $user->name . '!');
    }
}