<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Login LMS</title>
</head>
<body>
    <h2>Login Berhasil</h2>

    <p>Halo, {{ $userName }}!</p>

    <p>
        Kami ingin memberitahukan bahwa akun LMS SMA kamu
        baru saja berhasil digunakan untuk login.
    </p>

    <p>
        Waktu login: <strong>{{ $loginTime }}</strong>
    </p>

    <p>
        Jika kamu memang melakukan login tersebut,
        tidak perlu melakukan tindakan apa pun.
    </p>

    <p>
        Jika kamu tidak mengenali aktivitas ini,
        silakan hubungi administrator.
    </p>

    <hr>

    <p>Email otomatis dari LMS SMA.</p>
</body>
</html>