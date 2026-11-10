
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Materi - LMS SMA</title>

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
            max-width: 850px;
            margin: 0 auto;
            padding: 40px 22px 60px;
        }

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

        /* FORM CARD */
        .form-card {
            padding: 30px;
            border: 1px solid #394252;
            border-radius: 10px;
            background: #272d3a;
        }

        .form-card h2 {
            margin-bottom: 8px;
            color: #ffffff;
            font-size: 19px;
        }

        .form-description {
            margin-bottom: 25px;
            color: #9ca9bc;
            font-size: 13px;
            line-height: 1.6;
        }

        /* FORM INPUTS */
        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            color: #e5eaf2;
            font-size: 14px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            height: 45px;
            padding: 0 13px;
            border: 1px solid #4a5568;
            border-radius: 7px;
            outline: none;
            background: #363e4d;
            color: #ffffff;
            font-family: inherit;
            font-size: 14px;
            transition: border 0.2s, box-shadow 0.2s;
        }

        .form-group input::placeholder {
            color: #aeb9ca;
        }

        .form-group input:focus {
            border-color: #4778ff;
            box-shadow: 0 0 0 3px rgba(49, 94, 251, 0.18);
        }

        .form-group input::-webkit-calendar-picker-indicator {
            cursor: pointer;
            filter: invert(1);
        }

        .form-group input::-webkit-inner-spin-button {
            filter: invert(1);
        }

        .field-error {
            display: block;
            margin-top: 7px;
            color: #ff9ca8;
            font-size: 12px;
        }

        /* ERROR ALERT */
        .error-alert {
            margin-bottom: 22px;
            padding: 14px 17px;
            border: 1px solid #a74753;
            border-radius: 7px;
            background: #492b35;
            color: #ffb6be;
            font-size: 13px;
            line-height: 1.7;
        }

        .error-alert strong {
            display: block;
            margin-bottom: 6px;
        }

        .error-alert ul {
            padding-left: 20px;
        }

        /* FORM ACTIONS */
        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 11px;
            margin-top: 28px;
        }

        .btn-primary-custom {
            min-height: 43px;
            padding: 0 20px;
            border: none;
            border-radius: 7px;
            background: #315efb;
            color: #ffffff;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .btn-primary-custom:hover {
            background: #244bd1;
            color: #ffffff;
        }

        .btn-secondary-custom {
            min-height: 43px;
            padding: 0 20px;
            border: 1px solid #4a5568;
            border-radius: 7px;
            background: #363e4d;
            color: #e5eaf2;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .btn-secondary-custom:hover {
            background: #4a5568;
            color: #ffffff;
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

            .form-card {
                padding: 22px 18px;
            }

            .form-actions {
                flex-direction: column;
            }

            .form-actions a,
            .form-actions button {
                width: 100%;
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
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('materi.index') }}" class="active">Materi</a>
        </nav>

        <div class="navbar-right">
            <span class="user-name">
                {{ auth()->user()->name }}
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

        <section class="page-heading">
            <h1>Edit Materi</h1>
            <p>
                Perbarui informasi materi pembelajaran yang telah tersimpan.
            </p>
        </section>

        <section class="form-card">

            <h2>Informasi Materi</h2>

            <p class="form-description">
                Ubah informasi pada formulir berikut,
                kemudian simpan perubahan.
            </p>

            <!-- VALIDATION ERRORS -->
            @if ($errors->any())
                <div class="error-alert" role="alert">

                    <strong>
                        Periksa kembali data yang kamu masukkan:
                    </strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <!-- EDIT FORM -->
            <form
                action="{{ route('materi.update', $materi->id) }}"
                method="POST"
            >

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="judul">
                        Judul Materi
                    </label>

                    <input
                        type="text"
                        id="judul"
                        name="judul"
                        value="{{ old('judul', $materi->judul) }}"
                        placeholder="Masukkan judul materi"
                        required
                    >

                    @error('judul')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nama_guru">
                        Nama Guru / Penulis
                    </label>

                    <input
                        type="text"
                        id="nama_guru"
                        name="nama_guru"
                        value="{{ old('nama_guru', $materi->nama_guru) }}"
                        placeholder="Masukkan nama guru atau penulis"
                        required
                    >

                    @error('nama_guru')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="harga">
                        Biaya Akses Materi (Rp)
                    </label>

                    <input
                        type="number"
                        id="harga"
                        name="harga"
                        min="0"
                        step="1"
                        value="{{ old('harga', $materi->harga) }}"
                        placeholder="Masukkan biaya akses materi"
                        required
                    >

                    @error('harga')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tgl_terbit">
                        Tanggal Terbit
                    </label>

                    <input
                        type="date"
                        id="tgl_terbit"
                        name="tgl_terbit"
                        value="{{ old('tgl_terbit', $materi->tgl_terbit ? \Carbon\Carbon::parse($materi->tgl_terbit)->format('Y-m-d') : '') }}"
                        required
                    >

                    @error('tgl_terbit')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">

                    <button type="submit" class="btn-primary-custom">
                        Simpan Perubahan
                    </button>

                    <a
                        href="{{ route('materi.index') }}"
                        class="btn-secondary-custom"
                    >
                        Batal
                    </a>

                </div>

            </form>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        &copy; {{ date('Y') }} LMS SMA. Learning Management System.
    </footer>

</body>
</html>
