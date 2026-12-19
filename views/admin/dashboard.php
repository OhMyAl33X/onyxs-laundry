
<?php
$user = Auth::user();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Onyx's Laundry</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        :root {
            --navy: #101d3a;
            --blue: #1c3158;
            --yellow: #f5c542;
            --background: #f7f8fc;
            --muted: #778198;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--background);
            font-family: 'Segoe UI', sans-serif;
            opacity: 0;
            animation: pageEnter .6s ease forwards;
        }

        @keyframes pageEnter {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* NAVBAR */

        .dash-navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(16,29,58,.07);
        }

        .navbar-inner {
            max-width: 1180px;
            margin: auto;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: var(--yellow);
            color: var(--navy);
            border-radius: 13px;
            font-size: 23px;
            font-weight: 800;
        }

        .brand-name {
            color: var(--navy);
            font-size: 15px;
            font-weight: 800;
            letter-spacing: .8px;
        }

        .brand-caption {
            display: block;
            color: var(--muted);
            font-size: 10px;
            font-weight: 500;
            letter-spacing: .5px;
            margin-top: 3px;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .admin-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 19px;
            border: none;
            border-radius: 10px;
            background: var(--yellow);
            color: var(--navy);
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .25s ease;
        }

        .logout:hover {
            background: #ffda69;
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(245,197,66,.25);
        }

        /* MAIN CONTENT */

        .dashboard-container {
            max-width: 1180px;
            margin: auto;
            padding: 40px 25px 85px;
        }

        /* HERO */

        .welcome-hero {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 290px;
            padding: 48px 50px;
            margin-bottom: 65px;
            border-radius: 24px;
            background:
                radial-gradient(circle at 85% 20%, rgba(245,197,66,.16), transparent 28%),
                linear-gradient(125deg, #1c3158, #101d3a);
            box-shadow: 0 15px 35px rgba(16,29,58,.12);
            animation: heroEnter .7s .1s ease both;
        }

        @keyframes heroEnter {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .welcome-content {
            position: relative;
            z-index: 2;
            max-width: 650px;
        }

        .welcome-label {
            display: inline-block;
            padding: 8px 14px;
            margin-bottom: 19px;
            border: 1px solid rgba(245,197,66,.35);
            border-radius: 30px;
            background: rgba(245,197,66,.1);
            color: var(--yellow);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .welcome-content h1 {
            color: white;
            font-size: clamp(27px, 4vw, 39px);
            line-height: 1.2;
            letter-spacing: -1.2px;
            margin: 0 0 14px;
        }

        .welcome-content h1 span {
            color: var(--yellow);
        }

        .welcome-content p {
            max-width: 500px;
            color: #c4cede;
            font-size: 14px;
            line-height: 1.8;
            margin: 0;
        }

        .welcome-decoration {
            position: absolute;
            width: 310px;
            height: 310px;
            right: -80px;
            top: -110px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            pointer-events: none;
        }

        .welcome-decoration::before {
            content: "";
            position: absolute;
            width: 210px;
            height: 210px;
            right: 50px;
            top: 65px;
            border: 35px solid rgba(245,197,66,.10);
            border-radius: 50%;
        }

        .welcome-decoration::after {
            content: "O";
            position: absolute;
            right: 110px;
            top: 120px;
            color: rgba(245,197,66,.18);
            font-size: 95px;
            font-weight: 900;
        }

        /* SECTION HEADING */

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 15px;
            margin-bottom: 25px;
            animation: contentEnter .6s .2s ease both;
        }

        .section-eyebrow {
            display: block;
            color: #b38a16;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.7px;
            margin-bottom: 9px;
        }

        .section-heading h2 {
            color: var(--navy);
            font-size: 26px;
            letter-spacing: -.7px;
            margin: 0 0 7px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            margin: 0;
        }

        .menu-count {
            color: var(--muted);
            font-size: 12px;
            white-space: nowrap;
        }

        .menu-count strong {
            color: var(--navy);
            font-size: 17px;
        }

        /* MENU CARDS */

        .dash-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .dash-card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 225px;
            padding: 27px;
            overflow: hidden;
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 19px;
            box-shadow: 0 5px 20px rgba(16,29,58,.035);
            text-decoration: none;
            transition:
                transform .3s ease,
                box-shadow .3s ease,
                border-color .3s ease;
            opacity: 0;
            animation: cardEnter .55s ease forwards;
        }

        .dash-card:nth-child(1) { animation-delay: .25s; }
        .dash-card:nth-child(2) { animation-delay: .33s; }
        .dash-card:nth-child(3) { animation-delay: .41s; }
        .dash-card:nth-child(4) { animation-delay: .49s; }
        .dash-card:nth-child(5) { animation-delay: .57s; }

        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(22px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dash-card::before {
            content: "";
            position: absolute;
            width: 110px;
            height: 110px;
            right: -55px;
            top: -55px;
            border-radius: 50%;
            background: rgba(245,197,66,.09);
            transition: .3s ease;
        }

        .dash-card:hover {
            transform: translateY(-7px);
            border-color: #f0d77e;
            box-shadow: 0 17px 35px rgba(16,29,58,.09);
        }

        .dash-card:hover::before {
            transform: scale(1.5);
        }

        .dash-card-icon {
            position: relative;
            z-index: 1;
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            margin-bottom: 23px;
            border-radius: 15px;
            background: #fff5d7;
            color: #a17a13;
            font-size: 24px;
            transition: .3s ease;
        }

        .dash-card:hover .dash-card-icon {
            background: var(--yellow);
            color: var(--navy);
            transform: translateY(-3px) rotate(-4deg);
        }

        .dash-card h3 {
            position: relative;
            z-index: 1;
            color: var(--navy);
            font-size: 16px;
            margin: 0 0 9px;
        }

        .dash-card p {
            position: relative;
            z-index: 1;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            margin: 0;
            flex: 1;
        }

        .card-bottom {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 22px;
            padding-top: 15px;
            border-top: 1px solid #f0f1f5;
        }

        .card-link {
            color: #9a7410;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .card-arrow {
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #fff7df;
            color: var(--navy);
            font-size: 17px;
            transition: .25s ease;
        }

        .dash-card:hover .card-arrow {
            background: var(--yellow);
            transform: translateX(4px);
        }

        /* FOOTER */

        .dashboard-footer {
            margin-top: 75px;
            padding: 25px 0;
            border-top: 1px solid #e9ecf2;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            color: #929bad;
            font-size: 11px;
        }

        .dashboard-footer strong {
            color: var(--navy);
        }

        /* RESPONSIVE */

        @media(max-width: 850px) {
            .dash-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .welcome-hero {
                padding: 40px;
            }
        }

        @media(max-width: 600px) {
            .navbar-inner {
                padding: 12px 18px;
            }

            .brand-logo {
                width: 39px;
                height: 39px;
            }

            .brand-name {
                font-size: 12px;
            }

            .brand-caption {
                font-size: 9px;
            }

            .navbar-right {
                gap: 8px;
            }

            .admin-label {
                display: none;
            }

            .logout {
                padding: 10px 13px;
                font-size: 11px;
            }

            .dashboard-container {
                padding: 25px 18px 55px;
            }

            .welcome-hero {
                min-height: 250px;
                padding: 30px 25px;
                margin-bottom: 45px;
                border-radius: 19px;
            }

            .welcome-content h1 {
                font-size: 29px;
            }

            .welcome-content p {
                font-size: 12px;
            }

            .welcome-decoration {
                right: -180px;
            }

            .section-heading {
                align-items: flex-start;
            }

            .section-heading h2 {
                font-size: 22px;
            }

            .menu-count {
                display: none;
            }

            .dash-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .dash-card {
                min-height: 205px;
                padding: 23px;
            }

            .dashboard-footer {
                margin-top: 50px;
                flex-direction: column;
                text-align: center;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-delay: 0ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<header class="dash-navbar">
    <div class="navbar-inner">

        <a href="index.php?page=dashboard-admin" class="brand">
            <div class="brand-logo">O</div>

            <div>
                <span class="brand-name">ONYX'S LAUNDRY</span>
                <span class="brand-caption">Laundry Management System</span>
            </div>
        </a>

        <div class="navbar-right">
            <span class="admin-label">Administrator</span>

            <form action="index.php?page=logout" method="POST">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                >

                <button class="logout" type="submit">
                    Keluar ↗
                </button>
            </form>
        </div>

    </div>
</header>

<!-- MAIN -->
<main class="dashboard-container">

    <!-- HERO -->
    <section class="welcome-hero">

        <div class="welcome-content">

            <span class="welcome-label">
                DASHBOARD ADMIN / KASIR
            </span>

            <h1>
                Selamat bekerja,<br>
                <span><?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') ?>.</span>
            </h1>

            <p>
                Kelola operasional dan transaksi Onyx's Laundry
                dengan lebih mudah melalui satu dashboard.
                Pastikan setiap proses berjalan dengan baik.
            </p>

        </div>

        <div class="welcome-decoration"></div>

    </section>

    <!-- MENU -->
    <section class="menu-section">

        <div class="section-heading">

            <div>
                <span class="section-eyebrow">ADMINISTRATION</span>

                <h2>Menu Pengelolaan</h2>

                <p>
                    Semua kebutuhan operasional laundry tersedia di sini.
                </p>
            </div>

            <div class="menu-count">
                <strong>05</strong> Menu tersedia
            </div>

        </div>

        <div class="dash-grid">

            <a href="index.php?page=admin-customers" class="dash-card">

                <div class="dash-card-icon">♙</div>

                <h3>Data Pelanggan</h3>

                <p>
                    Kelola informasi dan data pelanggan
                    yang terdaftar pada sistem laundry.
                </p>

                <div class="card-bottom">
                    <span class="card-link">BUKA MENU</span>
                    <span class="card-arrow">→</span>
                </div>

            </a>

            <a href="index.php?page=layanan" class="dash-card">

                <div class="dash-card-icon">✧</div>

                <h3>Layanan dan Harga</h3>

                <p>
                    Atur daftar layanan laundry,
                    harga, dan informasi layanan.
                </p>

                <div class="card-bottom">
                    <span class="card-link">BUKA MENU</span>
                    <span class="card-arrow">→</span>
                </div>

            </a>

            <a href="index.php?page=admin-orders" class="dash-card">

                <div class="dash-card-icon">▤</div>

                <h3>Manajemen Pesanan</h3>

                <p>
                    Kelola pesanan laundry pelanggan
                    beserta rincian transaksi.
                </p>

                <div class="card-bottom">
                    <span class="card-link">BUKA MENU</span>
                    <span class="card-arrow">→</span>
                </div>

            </a>

            <a href="index.php?page=admin-payments" class="dash-card">

                <div class="dash-card-icon">▣</div>

                <h3>Manajemen Pembayaran</h3>

                <p>
                    Catat pembayaran DP, pelunasan,
                    dan riwayat pembayaran pelanggan.
                </p>

                <div class="card-bottom">
                    <span class="card-link">BUKA MENU</span>
                    <span class="card-arrow">→</span>
                </div>

            </a>

            <a href="index.php?page=admin-complaints" class="dash-card">

                <div class="dash-card-icon">☏</div>

                <h3>Data Komplain</h3>

                <p>
                    Lihat komplain pelanggan dan
                    kelola status penanganannya.
                </p>

                <div class="card-bottom">
                    <span class="card-link">BUKA MENU</span>
                    <span class="card-arrow">→</span>
                </div>

            </a>

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="dashboard-footer">
        <span>© <?= date("Y") ?> <strong>Onyx's Laundry</strong></span>
        <span>Laundry Management System</span>
    </footer>

</main>

</body>
</html>
