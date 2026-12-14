<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku — LibraryKu</title>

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
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 35px;
            padding-bottom: 30px;
            border-bottom: 1px solid #DED8E3;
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

        .btn-add {
            display: inline-block;
            padding: 13px 19px;
            background: #8065A9;
            color: white;
            font-size: 12px;
            transition: 0.2s;
            white-space: nowrap;
        }

        .btn-add:hover {
            background: #6D548F;
        }

        /* ALERT */
        .alert {
            padding: 14px 18px;
            background: #EEE8F4;
            color: #6D548F;
            font-size: 13px;
            margin-bottom: 25px;
        }

        /* TABLE */
        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .table-heading h2 {
            font-family: Georgia, serif;
            font-size: 25px;
            font-weight: normal;
        }

        .table-heading span {
            font-size: 10px;
            color: #A49DAD;
            letter-spacing: 1px;
        }

        .table-container {
            background: #FFFFFF;
            border: 1px solid #E9E5EC;
            padding: 10px 20px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 19px 12px;
            text-align: left;
            border-bottom: 1px solid #EEEAF2;
            font-size: 12px;
        }

        th {
            color: #918A9A;
            font-size: 10px;
            font-weight: normal;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        td {
            color: #514B58;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #FCFAFD;
        }

        .book-title {
            color: #302B38;
            font-weight: 600;
        }

        .stock {
            color: #8065A9;
            font-weight: 600;
        }

        .action {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .edit,
        .delete {
            padding: 8px 12px;
            border: none;
            font-size: 11px;
            cursor: pointer;
            font-family: Arial, sans-serif;
        }

        .edit {
            background: #F1ECF6;
            color: #8065A9;
        }

        .delete {
            background: #F9EEEE;
            color: #B65C5C;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #918A9A;
        }

        /* FOOTER */
        footer {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 35px;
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

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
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
                LibraryKu / Data Buku
            </div>

            <div class="profile">
                {{ auth()->user()->name }}
            </div>
        </header>

        <div class="content">

            <!-- HEADER -->
            <section class="page-heading">

                <div>
                    <p class="eyebrow">LIBRARY COLLECTION</p>

                    <h1>Data Buku</h1>

                    <p class="subtitle">
                        Kelola dan atur koleksi buku perpustakaan.
                    </p>
                </div>

                <a href="{{ route('books.create') }}" class="btn-add">
                    + Tambah Buku
                </a>

            </section>

            <!-- ALERT -->
            @if(session('success'))
                <div class="alert">
                    {{ session('success') }}
                </div>
            @endif

            <!-- TABLE -->
            <section>

                <div class="table-heading">
                    <h2>Book Collection</h2>
                    <span>DAFTAR KOLEKSI</span>
                </div>

                <div class="table-container">

                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th>Penerbit</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($books as $book)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td class="book-title">
                                        {{ $book->title }}
                                    </td>

                                    <td>{{ $book->author }}</td>

                                    <td>{{ $book->publisher }}</td>

                                    <td>{{ $book->category }}</td>

                                    <td class="stock">
                                        {{ $book->stock }}
                                    </td>

                                    <td>
                                        <div class="action">

                                            <a href="{{ route('books.edit', $book->id) }}"
                                               class="edit">
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('books.destroy', $book->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="delete">
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="empty">
                                        Belum ada data buku.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>

                </div>

            </section>

            <!-- FOOTER -->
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