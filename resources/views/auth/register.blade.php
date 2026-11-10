<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - LMS SMA</title>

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
            height: 66px;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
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
            gap: 35px;
        }

        .nav-links a {
            color: #d5dce8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: #ffffff;
        }

        .login-button {
            padding: 10px 18px;
            background: #315efb;
            color: #ffffff;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: background 0.2s;
        }

        .login-button:hover {
            background: #244bd1;
        }

        /* MAIN CONTENT */
        .main-container {
            min-height: calc(100vh - 106px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
        }

        /* REGISTER CARD */
        .register-card {
            width: 100%;
            max-width: 460px;
            padding: 32px;
            background: #272d3a;
            border: 1px solid #394252;
            border-radius: 10px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
        }

        .register-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .register-header h1 {
            margin-bottom: 10px;
            color: #ffffff;
            font-size: 29px;
            font-weight: 750;
        }

        .register-header p {
            color: #aeb9ca;
            font-size: 14px;
            line-height: 1.6;
        }

        /* FORM */
        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #e5eaf2;
            font-size: 14px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            height: 44px;
            padding: 0 13px;
            background: #363e4d;
            border: 1px solid #4a5568;
            border-radius: 7px;
            color: #ffffff;
            font-size: 14px;
            outline: none;
            transition: border 0.2s, box-shadow 0.2s;
        }

        .form-group input::placeholder {
            color: #aeb9ca;
        }

        .form-group input:focus {
            border-color: #4778ff;
            box-shadow: 0 0 0 3px rgba(49, 94, 251, 0.18);
        }

        /* REGISTER BUTTON */
        .submit-button {
            width: 100%;
            height: 45px;
            margin-top: 7px;
            border: none;
            border-radius: 7px;
            background: #315efb;
            color: #ffffff;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }

        .submit-button:hover {
            background: #244bd1;
        }

        .submit-button:active {
            transform: scale(0.99);
        }

        /* VALIDATION ERRORS */
        .error-message {
            margin-bottom: 18px;
            padding: 12px;
            border: 1px solid #a74753;
            border-radius: 7px;
            background: #492b35;
            color: #ffb6be;
            font-size: 13px;
            line-height: 1.6;
        }

        .field-error {
            display: block;
            margin-top: 6px;
            color: #ff9ca8;
            font-size: 12px;
        }

        /* DIVIDER AND LOGIN LINK */
        .divider {
            height: 1px;
            margin: 25px 0 20px;
            background: #414958;
        }

        .login-text {
            color: #c5cedd;
            text-align: center;
            font-size: 14px;
        }

        .login-text a {
            color: #6f95ff;
            font-weight: bold;
            text-decoration: none;
        }

        .login-text a:hover {
            color: #a4bcff;
            text-decoration: underline;
        }

        /* FOOTER */
        .footer {
            padding: 20px;
            color: #7f8ba0;
            text-align: center;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .navbar {
                height: 60px;
                padding: 0 18px;
            }

            .brand {
                font-size: 21px;
            }

            .nav-links {
                display: none;
            }

            .main-container {
                min-height: calc(100vh - 100px);
                padding: 25px 15px;
            }

            .register-card {
                padding: 26px 21px;
            }

            .register-header h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="/" class="brand">LMS SMA</a>

        <nav class="nav-links">
            <a href="/">Beranda</a>
            <a href="{{ route('login') }}">Login</a>
        </nav>

        <a href="{{ route('login') }}" class="login-button">
            Login
        </a>
    </header>

    <!-- REGISTER SECTION -->
    <main class="main-container">

        <section class="register-card">

            <div class="register-header">
                <h1>Buat Akun</h1>
                <p>
                    Bergabung dengan LMS SMA.<br>
                    Buat akun untuk memulai pengalaman belajar.
                </p>
            </div>

            <!-- VALIDATION ERRORS -->
            @if ($errors->any())
                <div class="error-message" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- REGISTER FORM -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                        autofocus
                        autocomplete="name"
                    >

                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan alamat email"
                        required
                        autocomplete="email"
                    >

                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Buat password"
                        required
                        autocomplete="new-password"
                    >

                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">
                        Konfirmasi Password
                    </label>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Masukkan ulang password"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="submit-button">
                    Daftar Sekarang
                </button>

            </form>

            <div class="divider"></div>

            <!-- LOGIN LINK -->
            <p class="login-text">
                Sudah memiliki akun?
                <a href="{{ route('login') }}">Login sekarang</a>
            </p>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        &copy; {{ date('Y') }} LMS SMA. Learning Management System.
    </footer>

</body>
</html>
