<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless(
            in_array($user->role, ['admin', 'guru', 'siswa'], true),
            403,
            'Role akun tidak valid.'
        );

        $notifikasi = $user->notifications()->latest()->take(10)->get();

        return view('dashboard', [
            'user'       => $user,
            'role'       => $user->role,
            'notifikasi' => $notifikasi,
        ]);
    }

    public function bacaSemua(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('status', 'Semua notifikasi ditandai sudah dibaca.');
    }
}