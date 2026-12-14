
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LibraryKu — Dashboard</title>

    <style>
        /* =================================
           RESET & GENERAL
        ================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #F8F7F4;
            color: #302B38;
            font-family: Arial, sans-serif;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* =================================
           SIDEBAR
        ================================= */

        .sidebar {
            width: 245px;
            min-width: 245px;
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
            transition: 0.25s ease;
        }

        .menu a:hover,
        .menu a.active {
            background: #F1ECF6;
            color: #8065A9;
        }

        .menu a:hover {
            padding-left: 20px;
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
            transition: 0.25s ease;
        }

        .logout button:hover {
            background: #F1ECF6;
            color: #8065A9;
            border-color: #8065A9;
        }

        /* =================================
           MAIN & TOPBAR
        ================================= */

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
            width: 100%;
            max-width: 1350px;
            padding: 55px;
        }

        /* =================================
           HERO
        ================================= */

        .hero {
            padding-bottom: 38px;
            border-bottom: 1px solid #DED8E3;
        }

        .eyebrow {
            color: #8065A9;
            font-size: 10px;
            letter-spacing: 3px;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-family: Georgia, serif;
            font-size: clamp(40px, 5vw, 62px);
            font-weight: normal;
            line-height: 1.12;
            letter-spacing: -2px;
            max-width: 650px;
        }

        .hero h1 em {
            color: #8065A9;
            font-weight: normal;
        }

        .hero-description {
            color: #918A9A;
            font-size: 13px;
            line-height: 1.9;
            margin-top: 20px;
            max-width: 480px;
        }

        .hero-link {
            display: inline-block;
            margin-top: 25px;
            padding-bottom: 6px;
            border-bottom: 1px solid #8065A9;
            color: #8065A9;
            font-size: 12px;
            transition: 0.25s ease;
        }

        .hero-link:hover {
            color: #6D548F;
            transform: translateX(5px);
        }

        /* =================================
           WELCOME
        ================================= */

        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            background: #EEE8F4;
            padding: 30px;
            margin-top: 35px;
        }

        .welcome-label {
            font-size: 10px;
            color: #8065A9;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .welcome h2 {
            font-family: Georgia, serif;
            font-size: 25px;
            font-weight: normal;
        }

        .welcome p {
            color: #77717F;
            font-size: 12px;
            margin-top: 10px;
            line-height: 1.8;
        }

        .welcome-mark {
            font-family: Georgia, serif;
            font-size: 55px;
            color: #B9A5D2;
        }

        /* =================================
           STATISTICS
        ================================= */

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 45px 0 20px;
        }

        .section-heading h2 {
            font-family: Georgia, serif;
            font-size: 25px;
            font-weight: normal;
        }

        .section-heading span {
            font-size: 10px;
            color: #A49DAD;
            letter-spacing: 1px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            border-top: 1px solid #DED8E3;
            border-bottom: 1px solid #DED8E3;
        }

        .stat {
            padding: 28px 25px;
            border-right: 1px solid #DED8E3;
        }

        .stat:first-child {
            padding-left: 0;
        }

        .stat:last-child {
            border-right: none;
        }

        .stat p {
            color: #918A9A;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .stat h3 {
            font-family: Georgia, serif;
            font-size: 43px;
            font-weight: normal;
            color: #8065A9;
        }

        /* =================================
           BOOK CATALOG
        ================================= */

        .catalog-section {
            margin-top: 50px;
            padding-bottom: 40px;
            border-bottom: 1px solid #DED8E3;
        }

        .catalog-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 20px;
        }

        .catalog-label {
            color: #8065A9;
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .catalog-heading h2 {
            font-family: Georgia, serif;
            font-size: 27px;
            font-weight: normal;
        }

        .catalog-description {
            color: #918A9A;
            font-size: 12px;
            margin-top: 10px;
        }

        .view-all {
            color: #8065A9;
            font-size: 12px;
            border-bottom: 1px solid #8065A9;
            padding-bottom: 5px;
            transition: 0.25s ease;
        }

        .view-all:hover {
            color: #6D548F;
            transform: translateX(5px);
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .book-card {
            min-width: 0;
            transition: transform 0.35s ease;
        }

        .book-card:hover {
            transform: translateY(-8px);
        }

        .book-cover {
            height: 210px;
            padding: 15px 12px;
            background: #DCD2EB;
            border-left: 5px solid rgba(48, 43, 56, 0.15);
            border-radius: 3px 8px 8px 3px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 3px 5px 12px rgba(48, 43, 56, 0.12);
            overflow: hidden;
            transition: box-shadow 0.35s ease;
        }

        .book-card:hover .book-cover {
            box-shadow: 5px 12px 22px rgba(48, 43, 56, 0.18);
        }

        .book-card:nth-child(6n + 2) .book-cover {
            background: #D8E0DC;
        }

        .book-card:nth-child(6n + 3) .book-cover {
            background: #E8D9D0;
        }

        .book-card:nth-child(6n + 4) .book-cover {
            background: #D7DCEB;
        }

        .book-card:nth-child(6n + 5) .book-cover {
            background: #E9E1C9;
        }

        .book-card:nth-child(6n + 6) .book-cover {
            background: #E4D5DF;
        }

        .cover-category {
            font-size: 9px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #51465E;
        }

        .cover-content {
            text-align: center;
            color: #302B38;
        }

        .cover-line {
            display: block;
            width: 30px;
            height: 2px;
            background: currentColor;
            margin: 0 auto 12px;
        }

        .cover-content h3 {
            font-family: Georgia, serif;
            font-size: 17px;
            font-weight: normal;
            line-height: 1.3;
            overflow-wrap: anywhere;
            margin-bottom: 8px;
        }

        .cover-content p {
            font-size: 9px;
        }

        .cover-brand {
            font-size: 8px;
            letter-spacing: 2px;
            text-align: center;
            color: #51465E;
        }

        .book-info {
            padding-top: 12px;
        }

        .book-info h4 {
            font-size: 12px;
            margin-bottom: 5px;
            color: #302B38;
        }

        .book-info p,
        .book-info span {
            display: block;
            font-size: 10px;
            color: #918A9A;
            margin-bottom: 5px;
        }

        /* =================================
           ABOUT
        ================================= */

        .about {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 35px;
            margin-top: 50px;
            padding-bottom: 40px;
            border-bottom: 1px solid #DED8E3;
        }

        .about-label {
            color: #8065A9;
            font-size: 10px;
            letter-spacing: 2px;
        }

        .about h2 {
            font-family: Georgia, serif;
            font-size: 29px;
            font-weight: normal;
            line-height: 1.35;
            margin-top: 15px;
        }

        .about p {
            color: #77717F;
            font-size: 13px;
            line-height: 2;
        }

        /* =================================
           FOOTER
        ================================= */

        footer {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 30px;
            color: #A49DAD;
            font-size: 11px;
        }

        /* =================================
           SCROLL ANIMATION
        ================================= */

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition:
                opacity 0.8s ease,
                transform 0.8s ease;
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: #8065A9;
            z-index: 9999;
            transition: width 0.1s linear;
        }

        .back-to-top {
            position: fixed;
            right: 25px;
            bottom: 25px;
            width: 42px;
            height: 42px;
            border: none;
            background: #8065A9;
            color: white;
            font-size: 20px;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: 0.3s ease;
            z-index: 1000;
        }

        .back-to-top.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .back-to-top:hover {
            background: #6D548F;
        }

        /* =================================
           RESPONSIVE: TABLET
        ================================= */

        @media (max-width: 1100px) {
            .content {
                padding: 40px 30px;
            }

            .book-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 18px;
            }
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 200px;
                min-width: 200px;
                padding: 25px 17px;
            }

            .logo {
                font-size: 25px;
            }

            .content {
                padding: 35px 25px;
            }

            .topbar {
                padding: 0 25px;
            }

            .hero h1 {
                font-size: 45px;
            }

            .book-cover {
                height: 190px;
            }
        }

        /* =================================
           RESPONSIVE: MOBILE
        ================================= */

        @media (max-width: 600px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 0;
                padding: 18px 20px;
                border-right: none;
                border-bottom: 1px solid #E9E5EC;
            }

            .logo {
                margin-bottom: 20px;
            }

            .menu-label {
                margin-bottom: 10px;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }

            .menu a {
                margin-bottom: 0;
                padding: 11px 13px;
            }

            .menu a:hover {
                padding-left: 13px;
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .logout button {
                text-align: center;
            }

            .topbar {
                height: 60px;
                padding: 0 20px;
            }

            .content {
                padding: 30px 20px;
            }

            .hero {
                padding-bottom: 28px;
            }

            .hero h1 {
                font-size: 39px;
                letter-spacing: -1px;
            }

            .hero-description {
                font-size: 12px;
            }

            .welcome {
                padding: 22px;
                margin-top: 25px;
            }

            .welcome h2 {
                font-size: 21px;
            }

            .welcome-mark {
                display: none;
            }

            .section-heading {
                margin-top: 35px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .stat,
            .stat:first-child {
                padding: 20px 0;
                border-right: none;
                border-bottom: 1px solid #DED8E3;
            }

            .stat:last-child {
                border-bottom: none;
            }

            .stat h3 {
                font-size: 35px;
            }

            .book-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 15px;
            }

            .book-cover {
                height: 180px;
            }

            .cover-content h3 {
                font-size: 14px;
            }

            .catalog-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .about {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            footer {
                flex-direction: column;
                gap: 10px;
            }

            .back-to-top {
                right: 15px;
                bottom: 15px;
            }
        }

        /* =================================
           ACCESSIBILITY
        ================================= */

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }

            .reveal {
                opacity: 1;
                transform: none;
            }
        }
    </style>
</head>

<body>

<!-- SCROLL PROGRESS -->
<div class="scroll-progress" id="scrollProgress"></div>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            Library<span>Ku.</span>
        </div>

        <p class="menu-label">MENU UTAMA</p>

        <nav class="menu">

            <a href="{{ route('dashboard') }}" class="active">
                Dashboard
            </a>

            <a href="{{ route('books.index') }}">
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

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="breadcrumb">
                LibraryKu / Dashboard
            </div>

            <div class="profile">
                {{ auth()->user()->name }}
            </div>

        </header>

        <div class="content">

            <!-- HERO -->
            <section class="hero reveal">

                <p class="eyebrow">
                    LIBRARY MANAGEMENT SYSTEM
                </p>

                <h1>
                    A place for <em>every</em> story.
                </h1>

                <p class="hero-description">
                    Selamat datang di LibraryKu, ruang digital
                    untuk mengelola, menyimpan, dan menemukan
                    berbagai koleksi buku.
                </p>

                <a href="{{ route('books.index') }}" class="hero-link">
                    Jelajahi koleksi buku →
                </a>

            </section>

            <!-- WELCOME -->
            <section class="welcome reveal">

                <div>

                    <p class="welcome-label">
                        PERSONAL GREETING
                    </p>

                    <h2>
                        Selamat datang, {{ auth()->user()->name }}.
                    </h2>

                    <p>
                        Senang melihatmu kembali di LibraryKu.
                        Mari kelola koleksi perpustakaan hari ini.
                    </p>

                </div>

                <div class="welcome-mark">
                    L.
                </div>

            </section>

            <!-- STATISTICS -->
            <section class="reveal">

                <div class="section-heading">

                    <h2>Library Overview</h2>

                    <span>RINGKASAN DATA</span>

                </div>

                <div class="stats">

                    <div class="stat">

                        <p>Total Buku</p>

                        <h3>
                            {{ \App\Models\Book::count() }}
                        </h3>

                    </div>

                    <div class="stat">

                        <p>Total Kategori</p>

                        <h3>
                            {{ \App\Models\Book::distinct('category')->count('category') }}
                        </h3>

                    </div>

                    <div class="stat">

                        <p>Total Pengguna</p>

                        <h3>
                            {{ \App\Models\User::count() }}
                        </h3>

                    </div>

                </div>

            </section>

            <!-- BOOK CATALOG -->
            @php
                $featuredBooks = \App\Models\Book::latest()->take(6)->get();
            @endphp

            <section class="catalog-section reveal">

                <div class="catalog-heading">

                    <div>

                        <p class="catalog-label">
                            OUR COLLECTION
                        </p>

                        <h2>
                            Explore Our Books
                        </h2>

                        <p class="catalog-description">
                            Temukan berbagai koleksi buku yang tersedia di LibraryKu.
                        </p>

                    </div>

                    <a href="{{ route('books.index') }}" class="view-all">
                        Lihat Semua Buku →
                    </a>

                </div>

                <div class="book-grid">

                    @forelse ($featuredBooks as $book)

                        <div class="book-card reveal">

                            <div class="book-cover">

                                <span class="cover-category">
                                    {{ $book->category }}
                                </span>

                                <div class="cover-content">

                                    <span class="cover-line"></span>

                                    <h3>
                                        {{ $book->title }}
                                    </h3>

                                    <p>
                                        {{ $book->author }}
                                    </p>

                                </div>

                                <div class="cover-brand">
                                    LIBRARYKU
                                </div>

                            </div>

                            <div class="book-info">

                                <h4>
                                    {{ $book->title }}
                                </h4>

                                <p>
                                    {{ $book->author }}
                                </p>

                                <span>
                                    {{ $book->category }}
                                </span>

                            </div>

                        </div>

                    @empty

                        <p>
                            Belum ada buku yang tersedia.
                        </p>

                    @endforelse

                </div>

            </section>

            <!-- ABOUT -->
            <section class="about reveal">

                <div>

                    <p class="about-label">
                        ABOUT LIBRARYKU
                    </p>

                    <h2>
                        Every book has a story to tell.
                    </h2>

                </div>

                <p>
                    LibraryKu adalah aplikasi manajemen perpustakaan
                    berbasis web untuk membantu pengelolaan data buku
                    secara digital. Pengguna dapat menambahkan,
                    melihat, memperbarui, dan menghapus data koleksi
                    buku dengan lebih mudah dan terorganisasi.
                </p>

            </section>

            <!-- FOOTER -->
            <footer class="reveal">

                <span>
                    © {{ date('Y') }} LibraryKu.
                </span>

                <span>
                    Library Management System
                </span>

            </footer>

        </div>

    </main>

</div>

<!-- BACK TO TOP -->
<button
    class="back-to-top"
    id="backToTop"
    aria-label="Kembali ke atas"
    title="Kembali ke atas"
>
    ↑
</button>

<!-- JAVASCRIPT ANIMATION -->
<script>

    // =================================
    // SCROLL REVEAL
    // =================================

    const revealElements = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window) {

        const revealObserver = new IntersectionObserver((entries, observer) => {

            entries.forEach((entry) => {

                if (entry.isIntersecting) {

                    entry.target.classList.add('show');

                    observer.unobserve(entry.target);

                }

            });

        }, {
            threshold: 0.10
        });

        revealElements.forEach((element) => {
            revealObserver.observe(element);
        });

    } else {

        revealElements.forEach((element) => {
            element.classList.add('show');
        });

    }


    // =================================
    // SCROLL PROGRESS
    // =================================

    const progress = document.getElementById('scrollProgress');

    function updateScrollProgress() {

        const scrollTop = window.scrollY;

        const scrollHeight =
            document.documentElement.scrollHeight - window.innerHeight;

        const percentage = scrollHeight > 0
            ? (scrollTop / scrollHeight) * 100
            : 0;

        progress.style.width = percentage + '%';

    }


    // =================================
    // BACK TO TOP
    // =================================

    const backToTop = document.getElementById('backToTop');

    function updateBackToTop() {

        if (window.scrollY > 300) {

            backToTop.classList.add('show');

        } else {

            backToTop.classList.remove('show');

        }

    }

    backToTop.addEventListener('click', function () {

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

    });


    // =================================
    // SCROLL EVENT
    // =================================

    window.addEventListener('scroll', function () {

        updateScrollProgress();

        updateBackToTop();

    }, {
        passive: true
    });

    // Jalankan sekali saat halaman dibuka
    updateScrollProgress();

    updateBackToTop();

</script>

</body>
</html>
