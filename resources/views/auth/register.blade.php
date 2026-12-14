
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - LibraryKu</title>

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

        .register-container {
            width: 100%;
            max-width: 460px;
        }

        .logo {
            text-align: center;
            font-family: Georgia, serif;
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 25px;
            color: #302B38;
        }

        .logo span {
            color: #8065A9;
        }

        .form-card {
            background: #FFFFFF;
            padding: 38px;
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
            font-size: 29px;
            font-weight: normal;
            line-height: 1.3;
            margin-bottom: 12px;
        }

        .description {
            color: #918A9A;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 27px;
        }

        .input-group {
            margin-bottom: 19px;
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

        .input-group input::placeholder {
            color: #B5AFBB;
        }

        .error {
            color: #B94A48;
            font-size: 12px;
            margin-top: 7px;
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
            margin-top: 5px;
        }

        .submit-btn:hover {
            background: #6D548F;
        }

        .login-link {
            text-align: center;
            font-size: 13px;
            color: #918A9A;
            margin-top: 24px;
        }

        .login-link a {
            color: #8065A9;
            font-weight: bold;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .footer {
            text-align: center;
            color: #918A9A;
            font-size: 11px;
            margin-top: 24px;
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

    <main class="register-container">

        <div class="logo">
            Library<span>Ku.</span>
        </div>

        <section class="form-card">

            <p class="form-label">CREATE ACCOUNT</p>

            <h1>Buat akun baru.</h1>

            <p class="description">
                Bergabunglah dengan LibraryKu dan mulai kelola koleksi bukumu.
            </p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="input-group">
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
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="email">Email</label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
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
                        placeholder="Buat password"
                        required
                        autocomplete="new-password"
                    >

                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="password_confirmation">
                        Konfirmasi Password
                    </label>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="submit-btn">
                    Daftar Sekarang
                </button>
            </form>

            <p class="login-link">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk di sini</a>
            </p>

        </section>

        <p class="footer">
            © {{ date('Y') }} LibraryKu. Library Management System.
        </p>

    </main>

</body>
</html>
