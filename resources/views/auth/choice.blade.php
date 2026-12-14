
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilihan Akun - LibraryKu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #F8F7F4;
            color: #302B38;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
        }

        header {
            height: 75px;
            background: #FFFFFF;
            border-bottom: 1px solid #E9E5EC;
            display: flex;
            align-items: center;
            padding: 0 7%;
        }

        .logo {
            font-family: Georgia, serif;
            font-size: 29px;
            letter-spacing: -1px;
        }

        .logo span {
            color: #8065A9;
        }

        main {
            width: 90%;
            max-width: 950px;
            margin: auto;
            padding: 65px 0;
        }

        .eyebrow {
            color: #8065A9;
            font-size: 10px;
            letter-spacing: 3px;
            margin-bottom: 20px;
        }

        h1 {
            font-family: Georgia, serif;
            font-size: clamp(38px, 5vw, 55px);
            font-weight: normal;
            line-height: 1.2;
        }

        h1 em {
            color: #8065A9;
        }

        .description {
            color: #918A9A;
            font-size: 13px;
            line-height: 1.9;
            margin-top: 18px;
            max-width: 480px;
        }

        .choices {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 45px;
        }

        .choice {
            background: #FFFFFF;
            border: 1px solid #E9E5EC;
            padding: 35px;
            text-decoration: none;
            color: inherit;
            transition: .2s;
        }

        .choice:hover {
            border-color: #8065A9;
            background: #F1ECF6;
        }

        .number {
            color: #8065A9;
            font-size: 11px;
            letter-spacing: 2px;
        }

        .choice h2 {
            font-family: Georgia, serif;
            font-weight: normal;
            font-size: 27px;
            margin-top: 30px;
        }

        .choice p {
            color: #918A9A;
            font-size: 12px;
            line-height: 1.8;
            margin-top: 12px;
        }

        .link {
            display: inline-block;
            color: #8065A9;
            font-size: 12px;
            margin-top: 30px;
            padding-bottom: 5px;
            border-bottom: 1px solid #8065A9;
        }

        footer {
            padding: 25px 7%;
            border-top: 1px solid #E9E5EC;
            color: #A49DAD;
            font-size: 11px;
            display: flex;
            justify-content: space-between;
        }

        @media (max-width: 600px) {
            .choices {
                grid-template-columns: 1fr;
            }

            .choice {
                padding: 28px;
            }

            footer {
                flex-direction: column;
                gap: 8px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">Library<span>Ku.</span></div>
    </header>

    <main>
        <p class="eyebrow">LIBRARY MANAGEMENT SYSTEM</p>

        <h1>
            Welcome to <em>LibraryKu.</em>
        </h1>

        <p class="description">
            Silakan pilih menu di bawah ini untuk melanjutkan.
            Masuk ke akun yang sudah tersedia atau buat akun baru
            untuk mulai menggunakan LibraryKu.
        </p>

        <div class="choices">

            <a href="{{ route('login') }}" class="choice">
                <span class="number">01 / LOGIN</span>
                <h2>Masuk Akun</h2>
                <p>
                    Sudah memiliki akun? Masuk untuk melanjutkan
                    dan mengelola koleksi buku.
                </p>
                <span class="link">Masuk Sekarang →</span>
            </a>

            <a href="{{ route('register') }}" class="choice">
                <span class="number">02 / REGISTER</span>
                <h2>Buat Akun</h2>
                <p>
                    Belum memiliki akun? Daftarkan diri untuk
                    mulai menggunakan LibraryKu.
                </p>
                <span class="link">Daftar Sekarang →</span>
            </a>

        </div>
    </main>

    <footer>
        <span>© {{ date('Y') }} LibraryKu.</span>
        <span>Library Management System</span>
    </footer>

</body>
</html>
