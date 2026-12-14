
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LibraryKu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F8F7F4;
            color: #302B38;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
        }

        .logo {
            text-align: center;
            font-family: Georgia, serif;
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 30px;
            color: #302B38;
        }

        .logo span {
            color: #8065A9;
        }

        .form-card {
            background: #FFFFFF;
            padding: 40px;
            border: 1px solid #E9E5EC;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(48, 43, 56, 0.04);
        }

        .form-label {
            color: #8065A9;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        h1 {
            font-family: Georgia, serif;
            font-size: 30px;
            font-weight: normal;
            line-height: 1.3;
            margin-bottom: 12px;
        }

        .description {
            color: #918A9A;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .input-group input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #E9E5EC;
            border-radius: 7px;
            background: #FFFFFF;
            color: #302B38;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        .input-group input:focus {
            border-color: #8065A9;
            box-shadow: 0 0 0 3px #EEE8F4;
        }

        .error {
            color: #B94A48;
            font-size: 12px;
            margin-top: 7px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 5px 0 25px;
            font-size: 13px;
            color: #918A9A;
        }

        .remember input {
            accent-color: #8065A9;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 7px;
            background: #8065A9;
            color: #FFFFFF;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .submit-btn:hover {
            background: #6D548F;
        }

        .register-link {
            text-align: center;
            font-size: 13px;
            color: #918A9A;
            margin-top: 25px;
        }

        .register-link a {
            color: #8065A9;
            font-weight: bold;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .footer {
            text-align: center;
            color: #918A9A;
            font-size: 11px;
            margin-top: 25px;
        }

        .status {
            background: #EEE8F4;
            color: #6D548F;
            padding: 12px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        @media (max-width: 480px) {
            .form-card {
                padding: 28px 22px;
            }

            h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

    <main class="login-container">

        <div class="logo">
            Library<span>Ku.</span>
        </div>

        <section class="form-card">

            <p class="form-label">WELCOME BACK</p>

            <h1>Selamat datang kembali.</h1>

            <p class="description">
                Masuk ke akunmu untuk mengelola koleksi buku LibraryKu.
            </p>

            @if (session('status'))
                <div class="status">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="input-group">
                    <label for="email">Email</label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                        autofocus
                        autocomplete="username"
                    >

                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="input-group">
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
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="remember">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                    >
                    <label for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="submit-btn">
                    Masuk ke LibraryKu
                </button>
            </form>

            <p class="register-link">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </p>

        </section>

        <p class="footer">
            © {{ date('Y') }} LibraryKu. Library Management System.
        </p>

    </main>

</body>
</html>
