```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku — LibraryKu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #F8F7F4;
            color: #302B38;
            font-family: Arial, sans-serif;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            flex-shrink: 0;
            background: #FFFFFF;
            border-right: 1px solid #E9E5EC;
            padding: 35px 25px;
            display: flex;
            flex-direction: column;
        }

        .logo {
            font-family: Georgia, serif;
            font-size: 29px;
            letter-spacing: -1px;
            margin-bottom: 65px;
        }

        .logo span {
            color: #8065A9;
        }

        .menu-label {
            font-size: 10px;
            letter-spacing: 2px;
            color: #A49DAD;
            margin-bottom: 18px;
        }

        .menu a {
            display: block;
            padding: 13px 15px;
            font-size: 13px;
            color: #77717F;
            margin-bottom: 5px;
            transition: 0.2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #F1ECF6;
            color: #8065A9;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout button {
            width: 100%;
            background: transparent;
            border: 1px solid #E9E5EC;
            padding: 12px;
            text-align: left;
            color: #77717F;
            cursor: pointer;
            font-size: 13px;
        }

        /* MAIN */
        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 75px;
            background: #FFFFFF;
            border-bottom: 1px solid #E9E5EC;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 55px;
        }

        .breadcrumb {
            color: #918A9A;
            font-size: 12px;
        }

        .profile {
            font-size: 12px;
            color: #77717F;
        }

        .content {
            max-width: 1250px;
            padding: 55px;
        }

        /* PAGE HEADER */
        .eyebrow {
            color: #8065A9;
            font-size: 10px;
            letter-spacing: 3px;
            margin-bottom: 18px;
        }

        .page-heading {
            padding-bottom: 30px;
            border-bottom: 1px solid #DED8E3;
            margin-bottom: 35px;
        }

        .page-heading h1 {
            font-family: Georgia, serif;
            font-size: clamp(35px, 4vw, 48px);
            font-weight: normal;
            letter-spacing: -1px;
        }

        .subtitle {
            color: #918A9A;
            font-size: 13px;
            margin-top: 12px;
        }

        /* FORM */
        .form-wrapper {
            max-width: 750px;
        }

        .form-heading {
            margin-bottom: 25px;
        }

        .form-heading h2 {
            font-family: Georgia, serif;
            font-size: 25px;
            font-weight: normal;
        }

        .form-heading p {
            color: #918A9A;
            font-size: 12px;
            margin-top: 8px;
        }

        .form-card {
            background: #FFFFFF;
            border: 1px solid #E9E5EC;
            padding: 35px;
        }

        .form-group {
            margin-bottom: 23px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-size: 12px;
            color: #514B58;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #DED8E3;
            background: #FFFFFF;
            color: #302B38;
            font-family: Arial, sans-serif;
            font-size: 13px;
            transition: 0.2s;
        }

        input:focus {
            outline: none;
            border-color: #8065A9;
        }

        input::placeholder {
            color: #B0AAB5;
        }

        .error {
            color: #B65C5C;
            font-size: 11px;
            margin-top: 7px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #EEEAF2;
        }

        .btn {
            padding: 13px 21px;
            border: none;
            font-size: 12px;
            cursor: pointer;
            font-family: Arial, sans-serif;
        }

        .save {
            background: #8065A9;
            color: #FFFFFF;
        }

        .save:hover {
            background: #6D548F;
        }

        .cancel {
            background: #F1ECF6;
            color: #51465E;
        }

        .cancel:hover {
            background: #E8DFF0;
        }

        /* FOOTER */
        footer {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 40px;
            color: #A49DAD;
            font-size: 11px;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 200px;
                padding: 25px 17px;
            }

            .content {
                padding: 35px 25px;
            }

            .topbar {
                padding: 0 25px;
            }
        }

        @media (max-width: 600px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 20px;
            }

            .logo {
                margin-bottom: 25px;
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .content {
                padding: 30px 20px;
            }

            .form-card {
                padding: 23px;
            }

            footer {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            Library<span>Ku.</span>
        </div>

        <p class="menu-label">MENU UTAMA</p>

        <nav class="menu">
            <a href="{{ route('dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('books.index') }}" class="active">
                Data Buku
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST" class="logout">
                @csrf
                <button type="submit">Keluar dari akun</button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <header class="topbar">
            <div class="breadcrumb">
                LibraryKu / Data Buku / Tambah Buku
            </div>

            <div class="profile">
                {{ auth()->user()->name }}
            </div>
        </header>

        <div class="content">

            <!-- PAGE HEADER -->
            <section class="page-heading">

                <p class="eyebrow">LIBRARY COLLECTION</p>

                <h1>Tambah Buku</h1>

                <p class="subtitle">
                    Tambahkan koleksi baru ke dalam perpustakaan LibraryKu.
                </p>

            </section>

            <!-- FORM -->
            <section class="form-wrapper">

                <div class="form-heading">
                    <h2>Book Information</h2>
                    <p>Lengkapi informasi buku yang ingin ditambahkan.</p>
                </div>

                <div class="form-card">

                    <form action="{{ route('books.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Judul Buku</label>

                            <input
                                type="text"
                                name="title"
                                value="{{ old('title') }}"
                                placeholder="Masukkan judul buku">

                            @error('title')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Penulis</label>

                            <input
                                type="text"
                                name="author"
                                value="{{ old('author') }}"
                                placeholder="Masukkan nama penulis">

                            @error('author')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Penerbit</label>

                            <input
                                type="text"
                                name="publisher"
                                value="{{ old('publisher') }}"
                                placeholder="Masukkan nama penerbit">

                            @error('publisher')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Kategori</label>

                            <input
                                type="text"
                                name="category"
                                value="{{ old('category') }}"
                                placeholder="Contoh: Novel, Teknologi, Sejarah">

                            @error('category')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Stok Buku</label>

                            <input
                                type="number"
                                name="stock"
                                value="{{ old('stock', 0) }}"
                                min="0"
                                placeholder="Masukkan jumlah stok">

                            @error('stock')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="buttons">

                            <button type="submit" class="btn save">
                                Simpan Buku
                            </button>

                            <a href="{{ route('books.index') }}" class="btn cancel">
                                Batal
                            </a>

                        </div>

                    </form>

                </div>

            </section>

            <footer>
                <span>© {{ date('Y') }} LibraryKu.</span>
                <span>Library Management System</span>
            </footer>

        </div>

    </main>

</div>

</body>
</html>
```