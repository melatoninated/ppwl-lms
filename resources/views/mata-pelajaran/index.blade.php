<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mata Pelajaran - LMS SMA</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #171b26;
            color: #f5f7fa;
        }

        .navbar {
            min-height: 66px;
            padding: 0 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            background: #202633;
            border-bottom: 1px solid #343c4b;
        }

        .brand {
            color: white;
            font-size: 23px;
            font-weight: 800;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            color: #c5cedd;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a.active,
        .nav-links a:hover { color: white; }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-name { color: #d5dce8; font-size: 13px; }

        .logout-button {
            padding: 9px 15px;
            border: 0;
            border-radius: 7px;
            background: #363e4d;
            color: white;
            cursor: pointer;
        }

        .container {
            max-width: 1150px;
            margin: auto;
            padding: 40px 25px 60px;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .heading h1 { font-size: 28px; margin-bottom: 8px; }
        .heading p { color: #9ca9bc; font-size: 14px; line-height: 1.6; }

        .button {
            display: inline-block;
            padding: 11px 17px;
            border: 0;
            border-radius: 7px;
            background: #315efb;
            color: white;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .button:hover { background: #244bd1; }

        .message {
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 7px;
            background: #174c38;
            color: #b8f5d6;
            font-size: 14px;
        }

        .error-box {
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 7px;
            background: #572d36;
            color: #ffd5dc;
            font-size: 14px;
        }

        .join-panel {
            margin-bottom: 30px;
            padding: 22px;
            border: 1px solid #394252;
            border-radius: 11px;
            background: #272d3a;
        }

        .join-panel h2 {
            margin-bottom: 8px;
            font-size: 18px;
        }

        .join-panel p {
            margin-bottom: 17px;
            color: #aeb9ca;
            font-size: 13px;
        }

        .join-form {
            display: flex;
            gap: 10px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #465064;
            border-radius: 7px;
            outline: none;
            background: #1d2330;
            color: white;
            font-size: 14px;
        }

        input:focus {
            border-color: #6487ff;
        }

        .join-form input { max-width: 400px; }

        .section-title {
            margin-bottom: 18px;
            font-size: 19px;
        }

        .class-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .class-card {
            overflow: hidden;
            border: 1px solid #394252;
            border-radius: 11px;
            background: #272d3a;
            transition: transform .2s, border-color .2s;
        }

        .class-card:hover {
            transform: translateY(-3px);
            border-color: #5478d5;
        }

        .class-banner {
            position: relative;
            height: 155px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: linear-gradient(120deg, #31518f, #24304b);
            overflow: hidden;
        }

        .class-banner img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .class-banner::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(15, 23, 42, 0.15),
                rgba(15, 23, 42, 0.75)
            );
        }

        .class-banner span,
        .class-banner h3 {
            position: relative;
            z-index: 1;
        }

        .class-banner span {
            color: #e0e7ff;
            font-size: 12px;
        }

        .class-banner h3 {
            color: white;
            font-size: 20px;
            overflow-wrap: anywhere;
        }

        .class-content { padding: 19px; }

        .class-description {
            min-height: 42px;
            margin-bottom: 17px;
            color: #aeb9ca;
            font-size: 13px;
            line-height: 1.6;
        }

        .class-meta {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding-top: 14px;
            border-top: 1px solid #3a4353;
            color: #aeb9ca;
            font-size: 12px;
        }

        .class-code {
            margin-top: 15px;
            padding: 10px;
            border-radius: 6px;
            background: #1d2330;
            color: #c8d5ff;
            font-size: 13px;
        }

        .admin-actions {
            display: flex;
            gap: 9px;
            margin-top: 15px;
        }

        .edit-button,
        .delete-button {
            flex: 1;
            padding: 10px;
            border: 0;
            border-radius: 6px;
            color: white;
            font-size: 12px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }

        .edit-button {
            background: #315efb;
        }

        .edit-button:hover {
            background: #244bd1;
        }

        .delete-button {
            background: #b83245;
        }

        .delete-button:hover {
            background: #922638;
        }

        .empty-state {
            grid-column: 1 / -1;
            padding: 45px 20px;
            border: 1px dashed #465064;
            border-radius: 11px;
            text-align: center;
            color: #aeb9ca;
        }

        .empty-state h3 {
            margin-bottom: 9px;
            color: white;
        }

        .footer {
            padding: 22px;
            border-top: 1px solid #343c4b;
            color: #7f8ba0;
            text-align: center;
            font-size: 12px;
        }

        @media (max-width: 850px) {
            .class-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 600px) {
            .navbar { padding: 15px 20px; flex-wrap: wrap; }
            .nav-links { order: 3; width: 100%; gap: 18px; }
            .user-name { display: none; }
            .container { padding: 30px 17px 45px; }
            .heading { align-items: flex-start; flex-direction: column; }
            .class-grid { grid-template-columns: 1fr; }
            .join-form { flex-direction: column; }
            .join-form input { max-width: none; }
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="{{ route('dashboard') }}" class="brand">LMS SMA</a>

    <nav class="nav-links">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('mata-pelajaran.index') }}" class="active">Mata Pelajaran</a>
        <a href="{{ route('materi.index') }}">Materi</a>
    </nav>

    <div class="navbar-right">
        <span class="user-name">{{ $user->name }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-button" type="submit">Logout</button>
        </form>
    </div>
</header>

<main class="container">

    <section class="heading">
        <div>
            <h1>Mata Pelajaran</h1>
            <p>Temukan kelas dan akses kegiatan pembelajaranmu di sini.</p>
        </div>

        @if ($user->role === 'admin')
            <a href="{{ route('mata-pelajaran.create') }}" class="button">
                + Buat Kelas
            </a>
        @endif
    </section>

    @if (session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error-box">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if ($user->role === 'siswa')
        <section class="join-panel">
            <h2>Gabung ke Kelas</h2>
            <p>Masukkan kode kelas yang diberikan oleh guru untuk bergabung.</p>

            <form method="POST" action="{{ route('mata-pelajaran.join') }}" class="join-form">
                @csrf
                <input
                    type="text"
                    name="kode_kelas"
                    value="{{ old('kode_kelas') }}"
                    placeholder="Contoh: AB12CD34"
                    maxlength="255"
                    required
                >
                <button type="submit" class="button">Gabung Kelas</button>
            </form>
        </section>
    @endif

    <h2 class="section-title">
        @if ($user->role === 'admin')
            Semua Kelas
        @elseif ($user->role === 'guru')
            Kelas yang Saya Ajar
        @else
            Kelas yang Saya Ikuti
        @endif
    </h2>

    <section class="class-grid">
        @forelse ($mataPelajarans as $kelas)
            <article class="class-card">

                <div class="class-banner">

                    @if ($kelas->thumbnail)
                        <img
                            src="{{ asset('storage/' . $kelas->thumbnail) }}"
                            alt="Thumbnail {{ $kelas->nama }}"
                        >
                    @endif

                    <span>LMS SMA · KELAS</span>
                    <h3>{{ $kelas->nama }}</h3>

                </div>

                <div class="class-content">
                    <p class="class-description">
                        {{ $kelas->deskripsi ?: 'Belum ada deskripsi kelas.' }}
                    </p>

                    <div class="class-meta">
                        <span>Guru: {{ $kelas->guru?->name ?? 'Belum ditentukan' }}</span>
                        <span>{{ $kelas->siswa_count }} siswa</span>
                    </div>

                    @if ($user->role === 'admin')
                        <div class="class-code">
                            Kode kelas: <strong>{{ $kelas->kode_kelas }}</strong>
                        </div>

                        <div class="admin-actions">
                            <a
                                href="{{ route('mata-pelajaran.edit', $kelas->id) }}"
                                class="edit-button"
                            >
                                Edit Kelas
                            </a>

                            <form
                                method="POST"
                                action="{{ route('mata-pelajaran.destroy', $kelas->id) }}"
                                style="flex: 1;"
                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus kelas ini?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-button" style="width: 100%;">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @endif

                </div>
            </article>
        @empty
            <div class="empty-state">
                <h3>Belum ada kelas</h3>

                @if ($user->role === 'admin')
                    <p>Buat kelas baru untuk mulai mengelola mata pelajaran.</p>
                @elseif ($user->role === 'guru')
                    <p>Belum ada kelas yang ditugaskan kepada akunmu.</p>
                @else
                    <p>Kamu belum bergabung ke kelas mana pun. Masukkan kode kelas untuk mulai belajar.</p>
                @endif
            </div>
        @endforelse
    </section>

</main>

<footer class="footer">
    &copy; {{ date('Y') }} LMS SMA. Learning Management System.
</footer>

</body>
</html>
