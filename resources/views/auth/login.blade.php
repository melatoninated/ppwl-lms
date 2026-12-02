<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LMS SMA</title>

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

        .signup-button {
            padding: 10px 18px;
            background: #315efb;
            color: #ffffff;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: background 0.2s;
        }

        .signup-button:hover {
            background: #244bd1;
        }

        /* MAIN CONTENT */
        .main-container {
            min-height: calc(100vh - 66px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 20px;
        }

        /* LOGIN CARD */
        .login-card {
            width: 100%;
            max-width: 430px;
            padding: 32px;
            background: #272d3a;
            border: 1px solid #394252;
            border-radius: 10px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
        }

        .login-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-header h1 {
            margin-bottom: 10px;
            color: #ffffff;
            font-size: 29px;
            font-weight: 750;
        }

        .login-header p {
            color: #aeb9ca;
            font-size: 14px;
            line-height: 1.6;
        }

        /* FORM */
        .form-group {
            margin-bottom: 18px;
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

        /* REMEMBER ME */
        .remember-row {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 4px 0 20px;
            color: #c5cedd;
            font-size: 13px;
        }

        .remember-row input {
            width: 15px;
            height: 15px;
            accent-color: #315efb;
            cursor: pointer;
        }

        /* LOGIN BUTTON */
        .login-button {
            width: 100%;
            height: 45px;
            border: none;
            border-radius: 7px;
            background: #315efb;
            color: #ffffff;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }

        .login-button:hover {
            background: #244bd1;
        }

        .login-button:active {
            transform: scale(0.99);
        }

        /* GOOGLE LOGIN */
        .google-login-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            height: 45px;
            margin-top: 20px;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            color: #333333;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            transition: background 0.2s, transform 0.2s;
        }

        .google-login-button:hover {
            background: #eeeeee;
        }

        .google-login-button:active {
            transform: scale(0.99);
        }

        .google-login-button svg {
            width: 19px;
            height: 19px;
        }

        /* LINKS */
        .forgot-password {
            display: block;
            margin-top: 20px;
            color: #aebfe9;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
        }

        .forgot-password:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .divider {
            height: 1px;
            margin: 25px 0 20px;
            background: #414958;
        }

        .register-text {
            color: #c5cedd;
            text-align: center;
            font-size: 14px;
        }

        .register-text a {
            color: #6f95ff;
            font-weight: bold;
            text-decoration: none;
        }

        .register-text a:hover {
            color: #a4bcff;
            text-decoration: underline;
        }

        /* ALERTS */
        .status-message {
            margin-bottom: 18px;
            padding: 12px;
            border: 1px solid #287b55;
            border-radius: 7px;
            background: #173d31;
            color: #9de8bd;
            font-size: 13px;
        }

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
                min-height: calc(100vh - 60px);
                padding: 25px 15px;
            }

            .login-card {
                padding: 26px 21px;
            }

            .login-header h1 {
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
            <a href="{{ route('register') }}">Registrasi</a>
        </nav>

        <a href="{{ route('register') }}" class="signup-button">
            Daftar
        </a>
    </header>

    <!-- LOGIN SECTION -->
    <main class="main-container">

        <section class="login-card">

            <div class="login-header">
                <h1>Login LMS SMA</h1>
                <p>
                    Selamat datang kembali!<br>
                    Masuk untuk melanjutkan pembelajaran.
                </p>
            </div>

            <!-- STATUS MESSAGE -->
            @if (session('status'))
                <div class="status-message" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <!-- VALIDATION ERRORS -->
            @if ($errors->any())
                <div class="error-message" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- LOGIN FORM -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan alamat email"
                        required
                        autofocus
                        autocomplete="username"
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
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password"
                    >

                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <label class="remember-row">
                    <input type="checkbox" name="remember" value="1">
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="login-button">
                    Login
                </button>

            </form>

            <!-- GOOGLE LOGIN -->
            <a href="{{ route('google.redirect') }}" class="google-login-button">

                <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.45 13.72 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.76 7.18l7.73 6C44.42 37.85 46.98 31.75 46.98 24.55z"/>
                    <path fill="#FBBC05" d="M10.53 28.59A14.4 14.4 0 0 1 9.75 24c0-1.59.27-3.13.76-4.59l-7.98-6.19A23.9 23.9 0 0 0 0 24c0 3.87.93 7.54 2.56 10.78l7.97-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.91-5.8l-7.73-6c-2.15 1.45-4.92 2.3-8.18 2.3-6.26 0-11.55-4.22-13.45-9.91l-7.98 6.19C6.51 43.62 14.62 48 24 48z"/>
                </svg>

                Login dengan Google
            </a>

            <!-- FORGOT PASSWORD -->
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="forgot-password">
                    Lupa password?
                </a>
            @endif

            <div class="divider"></div>

            <!-- REGISTER LINK -->
            <p class="register-text">
                Belum memiliki akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </p>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        &copy; {{ date('Y') }} LMS SMA. Learning Management System.
    </footer>

</body>
</html>
