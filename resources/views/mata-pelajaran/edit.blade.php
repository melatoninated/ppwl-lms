<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mata Pelajaran - LMS SMA</title>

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
            background: #202633;
            border-bottom: 1px solid #343c4b;
        }

        .brand {
            color: white;
            font-size: 23px;
            font-weight: 800;
            text-decoration: none;
        }

        .back-link {
            color: #c5cedd;
            font-size: 14px;
            text-decoration: none;
        }

        .container {
            width: 100%;
            max-width: 700px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .heading { margin-bottom: 25px; }

        .heading h1 {
            margin-bottom: 9px;
            font-size: 27px;
        }

        .heading p {
            color: #9ca9bc;
            font-size: 14px;
            line-height: 1.6;
        }

        .form-card {
            padding: 28px;
            border: 1px solid #394252;
            border-radius: 11px;
            background: #272d3a;
        }

        .form-group { margin-bottom: 21px; }

        label {
            display: block;
            margin-bottom: 9px;
            color: #e5eaf2;
            font-size: 13px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #465064;
            border-radius: 7px;
            outline: none;
            background: #1d2330;
            color: white;
            font-family: inherit;
            font-size: 14px;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #6487ff;
        }

        input[type="file"] { padding: 10px; }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .help-text {
            display: block;
            margin-top: 8px;
            color: #8996aa;
            font-size: 12px;
        }

        .current-image {
            display: block;
            width: 100%;
            max-height: 220px;
            margin-bottom: 12px;
            border-radius: 8px;
            object-fit: cover;
        }

        .no-image {
            padding: 25px;
            margin-bottom: 12px;
            border: 1px dashed #465064;
            border-radius: 8px;
            color: #aeb9ca;
            text-align: center;
            font-size: 13px;
        }

        .error {
            margin-top: 7px;
            color: #ff9ca9;
            font-size: 12px;
        }

        .error-box {
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 7px;
            background: #572d36;
            color: #ffd5dc;
            font-size: 13px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 27px;
        }

        .button {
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

        .button-secondary { background: #3b4557; }
        .button-secondary:hover { background: #4a5568; }

        @media (max-width: 500px) {
            .form-card { padding: 21px; }
            .actions { flex-direction: column-reverse; }
            .actions .button { text-align: center; }
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="{{ route('dashboard') }}" class="brand">LMS SMA</a>

    <a href="{{ route('mata-pelajaran.index') }}" class="back-link">
        Kembali ke Mata Pelajaran
    </a>
</header>

<main class="container">

    <section class="heading">
        <h1>Edit Mata Pelajaran</h1>
        <p>Perbarui informasi kelas, guru pengampu, atau thumbnail.</p>
    </section>

    <section class="form-card">

        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali data berikut:</strong>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('mata-pelajaran.update', $kelas->id) }}"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama">Nama Mata Pelajaran</label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama', $kelas->nama) }}"
                    maxlength="255"
                    required
                >

                @error('nama')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Kelas</label>

                <textarea
                    id="deskripsi"
                    name="deskripsi"
                >{{ old('deskripsi', $kelas->deskripsi) }}</textarea>

                @error('deskripsi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Thumbnail Saat Ini</label>

                @if ($kelas->thumbnail)
                    <img
                        src="{{ asset('storage/' . $kelas->thumbnail) }}"
                        alt="Thumbnail {{ $kelas->nama }}"
                        class="current-image"
                    >
                @else
                    <div class="no-image">
                        Kelas ini belum memiliki thumbnail.
                    </div>
                @endif
            </div>

            <div class="form-group">
                <label for="thumbnail">Ganti Thumbnail</label>

                <input
                    type="file"
                    id="thumbnail"
                    name="thumbnail"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <span class="help-text">
                    Kosongkan jika ingin mempertahankan thumbnail lama.
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                </span>

                @error('thumbnail')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="guru_id">Guru Pengampu</label>

                <select id="guru_id" name="guru_id" required>
                    <option value="">-- Pilih Guru --</option>

                    @foreach ($gurus as $guru)
                        <option
                            value="{{ $guru->id }}"
                            @selected(old('guru_id', $kelas->guru_id) == $guru->id)
                        >
                            {{ $guru->name }} ({{ $guru->email }})
                        </option>
                    @endforeach
                </select>

                @error('guru_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="actions">
                <a
                    href="{{ route('mata-pelajaran.index') }}"
                    class="button button-secondary"
                >
                    Batal
                </a>

                <button type="submit" class="button">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </section>

</main>

</body>
</html>
