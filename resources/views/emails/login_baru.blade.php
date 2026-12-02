<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Notifikasi Login Baru</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>Halo {{ $user->name }},</h2>
    <p>Akun Anda baru saja berhasil login ke <b>{{ config('app.name') }}</b>.</p>
    <ul>
        <li><b>Waktu Login:</b> {{ $waktuLogin }}</li>
        <li><b>Alamat IP:</b> {{ $ipAddress }}</li>
    </ul>
    <p>Jika Anda tidak mengenali aktivitas ini, segera hubungi administrator LMS.</p>
</body>
</html>