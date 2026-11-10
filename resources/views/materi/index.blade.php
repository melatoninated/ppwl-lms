
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Materi - LMS SMA</title>

    <!-- Bootstrap untuk komponen pagination Laravel -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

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
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            color: #c5cedd;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #ffffff;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-name {
            color: #d5dce8;
            font-size: 13px;
        }

        .logout-button {
            padding: 10px 16px;
            border: none;
            border-radius: 7px;
            background: #363e4d;
            color: #ffffff;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #4a5568;
        }

        /* MAIN */
        .main-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 38px 25px 55px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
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

        /* BUTTONS */
        .btn-primary-custom {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 7px;
            background: #315efb;
            color: #ffffff;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-primary-custom:hover {
            background: #244bd1;
            color: #ffffff;
        }

        .btn-secondary-custom {
            display: inline-block;
            padding: 11px 17px;
            border: 1px solid #4a5568;
            border-radius: 7px;
            background: #363e4d;
            color: #e5eaf2;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
        }

        .btn-secondary-custom:hover {
            background: #4a5568;
            color: #ffffff;
        }

        .btn-edit {
            padding: 8px 12px;
            border: 1px solid #6f88c8;
            border-radius: 6px;
            background: #354a78;
            color: #dce7ff;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
        }

        .btn-edit:hover {
            background: #46619a;
            color: #ffffff;
        }

        .btn-delete {
            padding: 8px 12px;
            border: 1px solid #a74753;
            border-radius: 6px;
            background: #492b35;
            color: #ffb6be;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-delete:hover {
            background: #673542;
            color: #ffffff;
        }

        /* ALERT */
        .alert-custom {
            margin-bottom: 20px;
            padding: 14px 17px;
            border: 1px solid #287b55;
            border-radius: 8px;
            background: #173d31;
            color: #9de8bd;
            font-size: 14px;
        }

        .alert-error {
            border-color: #a74753;
            background: #492b35;
            color: #ffb6be;
        }

        /* CONTENT PANEL */
        .content-panel {
            margin-bottom: 25px;
            padding: 25px;
            border: 1px solid #394252;
            border-radius: 10px;
            background: #272d3a;
        }

        .panel-title {
            margin-bottom: 18px;
            color: #ffffff;
            font-size: 17px;
            font-weight: bold;
        }

        /* SEARCH AND FILTER */
        .filter-form {
            display: grid;
            grid-template-columns: 1.5fr 1.2fr auto auto;
            gap: 12px;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
            min-height: 43px;
            padding: 0 13px;
            border: 1px solid #4a5568;
            border-radius: 7px;
            outline: none;
            background: #363e4d;
            color: #ffffff;
            font-size: 13px;
        }

        .filter-form input::placeholder {
            color: #aeb9ca;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color: #4778ff;
            box-shadow: 0 0 0 3px rgba(49, 94, 251, 0.18);
        }

        .filter-form select option {
            background: #272d3a;
            color: #ffffff;
        }

        /* TABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .materi-table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        .materi-table thead {
            background: #202633;
        }

        .materi-table th {
            padding: 15px 14px;
            border-bottom: 1px solid #465064;
            color: #dce5f4;
            text-align: left;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .materi-table td {
            padding: 15px 14px;
            border-bottom: 1px solid #394252;
            color: #d5dce8;
            font-size: 13px;
            vertical-align: middle;
        }

        .materi-table tbody tr:hover {
            background: #303847;
        }

        .materi-title {
            color: #ffffff !important;
            font-weight: bold;
        }

        .price {
            color: #9db8ff !important;
            font-weight: bold;
        }

        .action-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .empty-data {
            padding: 35px !important;
            color: #aeb9ca !important;
            text-align: center;
        }

        /* PAGINATION */
        .pagination-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
            margin-top: 24px;
        }

        .pagination-info {
            color: #9ca9bc;
            font-size: 13px;
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            border-color: #465064;
            background: #363e4d;
            color: #d5dce8;
            font-size: 13px;
        }

        .pagination .page-item.active .page-link {
            border-color: #315efb;
            background: #315efb;
            color: #ffffff;
        }

        .pagination .page-item.disabled .page-link {
            border-color: #394252;
            background: #272d3a;
            color: #718096;
        }

        /* STATISTICS */
        .statistics-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            padding: 20px;
            border: 1px solid #394252;
            border-radius: 9px;
            background: #272d3a;
        }

        .stat-card h3 {
            margin-bottom: 12px;
            color: #aeb9ca;
            font-size: 13px;
            font-weight: normal;
        }

        .stat-card p {
            color: #ffffff;
            font-size: 22px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .stat-card .stat-blue {
            color: #9db8ff;
        }

        .stat-card .stat-green {
            color: #8bd8ad;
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
        @media (max-width: 850px) {
            .filter-form {
                grid-template-columns: 1fr 1fr;
            }

            .statistics-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 15px 18px;
                flex-wrap: wrap;
            }

            .brand {
                font-size: 21px;
            }

            .nav-links {
                order: 3;
                width: 100%;
                gap: 20px;
            }

            .user-name {
                display: none;
            }

            .main-container {
                padding: 28px 15px 40px;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .content-panel {
                padding: 18px;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .statistics-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-card p {
                font-size: 17px;
            }
        }
    </style>
</head>

<body>

    @php
        $canManage = in_array(auth()->user()->role, ['admin', 'guru'], true);
    @endphp

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="{{ route('dashboard') }}" class="brand">LMS SMA</a>

        <nav class="nav-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('materi.index') }}" class="active">Materi</a>
        </nav>

        <div class="navbar-right">
            <span class="user-name">
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="main-container">

        <section class="page-heading">
            <div>
                <h1>Daftar Materi Pembelajaran</h1>
                <p>
                    Temukan dan kelola materi pembelajaran dalam LMS SMA.
                </p>
            </div>

            @if ($canManage)
                <a href="{{ route('materi.create') }}" class="btn-primary-custom">
                    + Tambah Materi
                </a>
            @endif
        </section>

        <!-- SUCCESS MESSAGE -->
        @if (session('success'))
            <div class="alert-custom">
                {{ session('success') }}
            </div>
        @endif

        <!-- ERROR MESSAGE -->
        @if (session('error'))
            <div class="alert-custom alert-error">
                {{ session('error') }}
            </div>
        @endif

        <!-- SEARCH AND FILTER -->
        <section class="content-panel">

            <h2 class="panel-title">Cari Materi</h2>

            <form
                action="{{ route('materi.index') }}"
                method="GET"
                class="filter-form"
            >

                <input
                    type="text"
                    name="search"
                    placeholder="Cari judul materi..."
                    value="{{ request('search') }}"
                >

                <select
                    name="nama_guru"
                    onchange="this.form.submit()"
                >
                    <option value="">Semua Guru / Penulis</option>

                    @foreach ($daftar_guru as $guru)
                        <option
                            value="{{ $guru }}"
                            {{ request('nama_guru') == $guru ? 'selected' : '' }}
                        >
                            {{ $guru }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn-primary-custom">
                    Cari
                </button>

                <a href="{{ route('materi.index') }}" class="btn-secondary-custom">
                    Reset
                </a>

            </form>

        </section>

        <!-- MATERIAL TABLE -->
        <section class="content-panel">

            <h2 class="panel-title">Data Materi Pelajaran</h2>

            <div class="table-wrapper">

                <table class="materi-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul Materi</th>
                            <th>Guru / Penulis</th>
                            <th>Biaya Akses</th>
                            <th>Tanggal Terbit</th>

                            @if ($canManage)
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($data_materi as $index => $materi)

                            <tr>
                                <td>
                                    {{ $data_materi->firstItem() + $index }}
                                </td>

                                <td class="materi-title">
                                    {{ $materi->judul }}
                                </td>

                                <td>
                                    {{ $materi->nama_guru }}
                                </td>

                                <td class="price">
                                    Rp {{ number_format($materi->harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($materi->tgl_terbit)->format('d/m/Y') }}
                                </td>

                                @if ($canManage)
                                    <td>
                                        <div class="action-group">

                                            <a
                                                href="{{ route('materi.edit', $materi->id) }}"
                                                class="btn-edit"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('materi.destroy', $materi->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus materi ini?');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn-delete">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                @endif

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="{{ $canManage ? 6 : 5 }}"
                                    class="empty-data"
                                >
                                    Materi pembelajaran tidak ditemukan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            @if ($data_materi->hasPages())
                <div class="pagination-container">

                    <p class="pagination-info">
                        Menampilkan {{ $data_materi->firstItem() ?? 0 }}
                        sampai {{ $data_materi->lastItem() ?? 0 }}
                        dari {{ $data_materi->total() }} materi
                    </p>

                    {{ $data_materi->links('pagination::bootstrap-5') }}

                </div>
            @endif

        </section>

        <!-- STATISTICS -->
        <h2 class="panel-title">Statistik Materi</h2>

        <section class="statistics-grid">

            <article class="stat-card">
                <h3>Total Materi</h3>
                <p>{{ $total_materi }}</p>
            </article>

            <article class="stat-card">
                <h3>Total Biaya / Harga</h3>
                <p class="stat-green">
                    Rp {{ number_format($total_harga, 0, ',', '.') }}
                </p>
            </article>

            <article class="stat-card">
                <h3>Harga Tertinggi</h3>
                <p class="stat-blue">
                    Rp {{ number_format($harga_tertinggi, 0, ',', '.') }}
                </p>
            </article>

            <article class="stat-card">
                <h3>Harga Terendah</h3>
                <p>
                    Rp {{ number_format($harga_terendah, 0, ',', '.') }}
                </p>
            </article>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        &copy; {{ date('Y') }} LMS SMA. Learning Management System.
    </footer>

</body>
</html>
