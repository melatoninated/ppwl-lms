<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - LMS SMA</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #171b26;
            color: #f5f7fa;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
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
            color: #ffffff;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
            text-decoration: none;
            white-space: nowrap;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            color: #c5cedd;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #ffffff;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .notif-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .notif-badge {
            background: #e53e3e;
            color: #ffffff;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .notif-read-btn {
            padding: 7px 12px;
            border: none;
            border-radius: 6px;
            background: #315efb;
            color: #ffffff;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
            transition: background 0.2s;
        }

        .notif-read-btn:hover {
            background: #244bd1;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }

        .user-name {
            color: #d5dce8;
            font-size: 13px;
            font-weight: 600;
        }

        .logout-button {
            padding: 10px 17px;
            border: none;
            border-radius: 7px;
            background: #363e4d;
            color: #ffffff;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }

        .logout-button:hover {
            background: #4a5568;
        }

        /* MAIN CONTENT */
        .main-container {
            width: 100%;
            max-width: 1150px;
            margin: 0 auto;
            padding: 40px 25px 60px;
        }

        /* ALERT */
        .status-alert {
            margin-bottom: 22px;
            padding: 13px 16px;
            border: 1px solid #287b55;
            border-radius: 8px;
            background: #173d31;
            color: #9de8bd;
            font-size: 14px;
        }

        /* PAGE TITLE */
        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin-bottom: 8px;
            color: #ffffff;
            font-size: 27px;
        }

        .page-heading p {
            color: #9ca9bc;
            font-size: 14px;
            line-height: 1.6;
        }

        /* WELCOME SECTION */
        .welcome {
            position: relative;
            overflow: hidden;
            padding: 32px;
            border: 1px solid #354d83;
            border-radius: 11px;
            background: linear-gradient(120deg, #243d7b, #202d4c);
        }

        .welcome h2 {
            margin-bottom: 12px;
            color: #ffffff;
            font-size: 27px;
        }

        .welcome p {
            max-width: 650px;
            color: #d5def1;
            font-size: 14px;
            line-height: 1.7;
        }

        .role-badge {
            display: inline-block;
            margin-top: 20px;
            padding: 7px 13px;
            border: 1px solid #7698ed;
            border-radius: 20px;
            background: #31518f;
            color: #ffffff;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* SECTION TITLE */
        .section-heading {
            margin: 35px 0 18px;
            color: #ffffff;
            font-size: 19px;
        }

        /* CARD GRID */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .dashboard-card {
            padding: 25px;
            border: 1px solid #394252;
            border-radius: 10px;
            background: #272d3a;
            transition: border-color 0.2s, transform 0.2s;
        }

        .dashboard-card:hover {
            border-color: #5478d5;
            transform: translateY(-3px);
        }

        .card-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 19px;
            border-radius: 9px;
            background: #354a78;
            color: #a9c0ff;
            font-size: 20px;
            font-weight: bold;
        }

        .dashboard-card h3 {
            margin-bottom: 10px;
            color: #ffffff;
            font-size: 17px;
        }

        .dashboard-card p {
            margin-bottom: 20px;
            color: #aeb9ca;
            font-size: 13px;
            line-height: 1.7;
        }

        .card-link {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 6px;
            background: #315efb;
            color: #ffffff;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            transition: background 0.2s;
        }

        .card-link:hover {
            background: #244bd1;
        }

        /* ACCOUNT INFORMATION & NOTIFICATIONS */
        .account-card {
            margin-top: 25px;
            padding: 24px;
            border: 1px solid #394252;
            border-radius: 10px;
            background: #272d3a;
        }

        .account-card h3 {
            margin-bottom: 20px;
            color: #ffffff;
            font-size: 17px;
        }

        .account-info {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .info-item label {
            display: block;
            margin-bottom: 7px;
            color: #8795aa;
            font-size: 12px;
        }

        .info-item span {
            color: #e5eaf2;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .notif-item {
            padding: 12px 0;
            border-bottom: 1px solid #394252;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: 14px;
        }

        .notif-item:last-child {
            border-bottom: none;
        }

        .notif-item.unread {
            font-weight: bold;
            color: #ffffff;
        }

        .notif-item.read {
            opacity: 0.65;
            color: #c5cedd;
        }

        .notif-time {
            color: #8795aa;
            font-size: 12px;
            white-space: nowrap;
        }

        /* FOOTER */
        .footer {
            padding: 22px;
            border-top: 1px solid #343c4b;
            color: #7f8ba0;
            text-align: center;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 700px) {
            .navbar {
                padding: 15px 20px;
                flex-wrap: wrap;
            }

            .nav-links {
                order: 3;
                width: 100%;
                gap: 22px;
                padding-top: 5px;
            }

            .navbar-right {
                gap: 10px;
                flex-wrap: wrap;
            }

            .user-name {
                display: none;
            }

            .main-container {
                padding: 30px 17px 45px;
            }

            .welcome {
                padding: 25px 22px;
            }

            .welcome h2 {
                font-size: 23px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .account-info {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 400px) {
            .brand {
                font-size: 21px;
            }

            .nav-links {
                gap: 16px;
            }

            .nav-links a {
                font-size: 12px;
            }

            .welcome h2 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <a href="{{ route('dashboard') }}" class="brand">
            LMS SMA
        </a>

        <nav class="nav-links">
            <a href="{{ route('dashboard') }}" class="active">
                Dashboard
            </a>

            <a href="{{ route('materi.index') }}">
                Materi
            </a>

            <a href="{{ route('mata-pelajaran.index') }}">
                Mata Pelajaran
            </a>
        </nav>

        <div class="navbar-right">
            @if ($user->isAdmin())
                @php $unreadCount = $user->unreadNotifications->count(); @endphp
                <div class="notif-group">
                    <span class="notif-badge">
                        Notifikasi: {{ $unreadCount }}
                    </span>

                    @if ($unreadCount > 0)
                        <form method="POST" action="{{ route('notifikasi.baca') }}">
                            @csrf
                            <button type="submit" class="notif-read-btn">
                                Tandai semua dibaca
                            </button>
                        </form>
                    @endif
                </div>
            @endif

            @if ($user->avatar)
                <img src="{{ $user->avatar }}" alt="avatar" referrerpolicy="no-referrer" class="user-avatar">
            @endif

            <span class="user-name">
                {{ $user->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">
                    Logout
                </button>
            </form>
        </div>

    </header>

    <!-- MAIN CONTENT -->
    <main class="main-container">

        <!-- PAGE TITLE -->
        <section class="page-heading">
            <h1>Dashboard</h1>
            <p>
                Selamat datang di Learning Management System SMA.
                Kelola aktivitas pembelajaran melalui halaman ini.
            </p>
        </section>

        @if (session('status'))
            <div class="status-alert">
                {{ session('status') }}
            </div>
        @endif

        <!-- WELCOME -->
        <section class="welcome">

            <h2>
                Selamat datang, {{ $user->name }}!
            </h2>

            @if ($role === 'admin')
                <p>
                    Selamat datang di area administrasi LMS SMA.
                    Kamu memiliki akses untuk mengelola materi pembelajaran
                    dan mendukung pengelolaan sistem.
                </p>

            @elseif ($role === 'guru')
                <p>
                    Selamat datang di area guru LMS SMA.
                    Gunakan halaman ini untuk mengelola materi
                    dan mendukung kegiatan pembelajaran siswa.
                </p>

            @elseif ($role === 'siswa')
                <p>
                    Selamat datang di area siswa LMS SMA.
                    Temukan dan pelajari materi yang tersedia
                    untuk mendukung kegiatan belajarmu.
                </p>
            @endif

            <span class="role-badge">
                {{ ucfirst($role) }}
            </span>

        </section>

        <!-- DASHBOARD MENU -->
        <h2 class="section-heading">
            Menu Utama
        </h2>

        <section class="dashboard-grid">

            @if ($role === 'admin')

                <article class="dashboard-card">
                    <div class="card-icon">A</div>

                    <h3>Kelola Materi</h3>

                    <p>
                        Lihat dan kelola seluruh materi pembelajaran
                        yang tersedia dalam sistem LMS SMA.
                    </p>

                    <a href="{{ route('materi.index') }}" class="card-link">
                        Buka Materi
                    </a>
                </article>

                <article class="dashboard-card">
                    <div class="card-icon">+</div>

                    <h3>Tambah Materi</h3>

                    <p>
                        Tambahkan materi pembelajaran baru agar
                        dapat digunakan dalam kegiatan belajar.
                    </p>

                    <a href="{{ route('materi.create') }}" class="card-link">
                        Tambah Materi
                    </a>
                </article>

            @elseif ($role === 'guru')

                <article class="dashboard-card">
                    <div class="card-icon">G</div>

                    <h3>Kelola Materi</h3>

                    <p>
                        Lihat dan kelola materi pembelajaran
                        yang akan digunakan oleh siswa.
                    </p>

                    <a href="{{ route('materi.index') }}" class="card-link">
                        Buka Materi
                    </a>
                </article>

                <article class="dashboard-card">
                    <div class="card-icon">+</div>

                    <h3>Tambah Materi</h3>

                    <p>
                        Buat dan tambahkan materi pembelajaran
                        baru untuk mendukung proses belajar.
                    </p>

                    <a href="{{ route('materi.create') }}" class="card-link">
                        Tambah Materi
                    </a>
                </article>

            @elseif ($role === 'siswa')

                <article class="dashboard-card">
                    <div class="card-icon">M</div>

                    <h3>Materi Pembelajaran</h3>

                    <p>
                        Jelajahi daftar materi pembelajaran
                        yang telah tersedia untuk dipelajari.
                    </p>

                    <a href="{{ route('materi.index') }}" class="card-link">
                        Lihat Materi
                    </a>
                </article>

            @endif

        </section>

        <!-- ACCOUNT INFORMATION -->
        <section class="account-card">

            <h3>Informasi Akun</h3>

            <div class="account-info">

                <div class="info-item">
                    <label>Nama Lengkap</label>
                    <span>{{ $user->name }}</span>
                </div>

                <div class="info-item">
                    <label>Email</label>
                    <span>{{ $user->email }}</span>
                </div>

                <div class="info-item">
                    <label>Role Pengguna</label>
                    <span>{{ ucfirst($role) }}</span>
                </div>

                <div class="info-item">
                    <label>Status Akun</label>
                    <span>Aktif</span>
                </div>

            </div>

        </section>

        <!-- NOTIFICATIONS -->
        <section class="account-card">

            <h3>Notifikasi Terbaru</h3>

            @forelse ($notifikasi as $n)
                <div class="notif-item {{ $n->read_at ? 'read' : 'unread' }}">
                    <span>{{ $n->data['pesan'] ?? $n->data['message'] ?? 'Notifikasi baru' }}</span>
                    <small class="notif-time">{{ $n->created_at->diffForHumans() }}</small>
                </div>
            @empty
                <p style="color:#aeb9ca; font-size:13px;">Belum ada notifikasi.</p>
            @endforelse

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        &copy; {{ date('Y') }} LMS SMA. Learning Management System.
    </footer>

</body>
</html>