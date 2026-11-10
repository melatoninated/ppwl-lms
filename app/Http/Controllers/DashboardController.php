<?php

namespace App\Http\Controllers;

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

        return view('dashboard', [
            'user' => $user,
            'role' => $user->role,
        ]);
    }
}
