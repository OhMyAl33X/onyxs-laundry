
<?php

$user = Auth::user();

$namaAdmin = htmlspecialchars(
    $user['nama'] ?? 'Administrator',
    ENT_QUOTES,
    'UTF-8'
);

$csrfToken = htmlspecialchars(
    $_SESSION['csrf_token'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

$currentPage = $_GET['page'] ?? 'dashboard-admin';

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
            --sidebar-large: 250px;
            --sidebar-small: 76px;
            --navy: #101d3a;
            --yellow: #f5c542;
            --page-bg: #f4f6fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--page-bg);
            color: #263248;
            font-family: Arial, sans-serif;
        }

        /* SIDEBAR */

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-large);
            height: 100vh;
            height: 100dvh;
            background: var(--navy);
            color: white;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: width 0.25s ease;
            overflow: hidden;
        }

        body.sidebar-collapsed .admin-sidebar {
            width: var(--sidebar-small);
        }

        .admin-sidebar-header {
            height: 85px;
            min-height: 85px;
            padding: 0 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            white-space: nowrap;
        }

        .admin-logo {
            width: 38px;
            min-width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--yellow);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: bold;
        }

        .admin-brand {
            font-size: 16px;
            font-weight: bold;
            line-height: 1.4;
            white-space: nowrap;
        }

        .admin-brand small {
            display: block;
            font-size: 11px;
            font-weight: normal;
            color: #b9c3d7;
        }

        body.sidebar-collapsed .admin-sidebar-header {
            padding: 0;
            justify-content: center;
        }

        body.sidebar-collapsed .admin-brand {
            display: none;
        }

        .admin-sidebar-menu {
            padding: 22px 12px;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .admin-sidebar-menu::-webkit-scrollbar {
            width: 4px;
        }

        .admin-sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
        }

        .admin-menu-label {
            padding: 0 12px;
            margin-bottom: 12px;
            color: #8795b0;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        body.sidebar-collapsed .admin-menu-label {
            display: none;
        }

        .admin-menu-link {
            min-height: 46px;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 9px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            white-space: nowrap;
            transition: 0.2s;
            overflow: hidden;
        }

        .admin-menu-link:hover {
            background: rgba(255,255,255,0.09);
            color: white;
        }

        .admin-menu-link.active {
            background: var(--yellow);
            color: var(--navy);
            font-weight: bold;
        }

        .admin-menu-icon {
            width: 22px;
            min-width: 22px;
            text-align: center;
            font-size: 18px;
        }

        body.sidebar-collapsed .admin-menu-link {
            justify-content: center;
            padding: 13px 0;
        }

        body.sidebar-collapsed .admin-menu-text {
            display: none;
        }

        .admin-sidebar-footer {
            padding: 15px 12px;
            border-top: 1px solid rgba(255,255,255,0.1);
            flex-shrink: 0;
        }

        .admin-sidebar-footer form {
            margin: 0;
        }

        .logout-button {
            width: 100%;
            min-height: 43px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 10px 13px;
            background: rgba(255,255,255,0.08);
            color: white;
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }

        .logout-button:hover {
            background: #d94b4b;
            border-color: #d94b4b;
        }

        .logout-icon {
            width: 22px;
            min-width: 22px;
            text-align: center;
            font-size: 18px;
        }

        body.sidebar-collapsed .logout-button {
            justify-content: center;
            padding: 10px 0;
        }

        body.sidebar-collapsed .logout-text {
            display: none;
        }

        /* MAIN CONTENT */

        .admin-main {
            min-width: 0;
            min-height: 100vh;
            margin-left: var(--sidebar-large);
            transition: margin-left 0.25s ease;
        }

        body.sidebar-collapsed .admin-main {
            margin-left: var(--sidebar-small);
        }

        .admin-topbar {
            height: 65px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .admin-topbar-title {
            font-size: 14px;
            font-weight: bold;
            color: var(--navy);
        }

        .admin-topbar-role {
            color: #718096;
            font-size: 13px;
        }

        .main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 35px 24px 45px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            color: var(--navy);
            margin: 0 0 8px;
            font-size: 25px;
        }

        .page-header p {
            color: #778198;
            font-size: 14px;
            margin: 0;
        }

        /* WELCOME */

        .welcome-box {
            background: linear-gradient(120deg, #101d3a, #1c3159);
            color: white;
            padding: 27px 30px;
            border-radius: 13px;
            margin-bottom: 30px;
        }

        .welcome-label {
            display: inline-block;
            color: var(--yellow);
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
        }

        .welcome-box h2 {
            margin: 0 0 9px;
            font-size: 21px;
        }

        .welcome-box p {
            margin: 0;
            color: #c4ccda;
            font-size: 14px;
            line-height: 1.6;
        }

        /* MENU */

        .menu-section {
            margin-bottom: 30px;
        }

        .section-heading {
            margin-bottom: 18px;
        }

        .section-heading h3 {
            color: var(--navy);
            font-size: 19px;
            margin: 0 0 7px;
        }

        .section-heading p {
            color: #929bad;
            font-size: 13px;
            margin: 0;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .menu-card {
            display: block;
            min-width: 0;
            background: white;
            padding: 23px;
            border-radius: 12px;
            border: 1px solid #e9edf4;
            box-shadow: 0 3px 12px rgba(16,29,58,0.03);
            text-decoration: none;
            transition: 0.2s;
        }

        .menu-card:hover {
            transform: translateY(-4px);
            border-color: var(--yellow);
            box-shadow: 0 7px 20px rgba(16,29,58,0.08);
        }

        .menu-card-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: #edf1fa;
            color: #263e6b;
            font-size: 21px;
            margin-bottom: 18px;
        }

        .menu-card:nth-child(2) .menu-card-icon {
            background: #e5f5ec;
            color: #25804d;
        }

        .menu-card:nth-child(3) .menu-card-icon {
            background: #fff3dc;
            color: #c48a18;
        }

        .menu-card:nth-child(4) .menu-card-icon {
            background: #e3f3f7;
            color: #287b91;
        }

        .menu-card:nth-child(5) .menu-card-icon {
            background: #fdeaea;
            color: #c34e4e;
        }

        .menu-card h3 {
            color: var(--navy);
            font-size: 16px;
            margin: 0 0 9px;
        }

        .menu-card p {
            color: #8993a6;
            font-size: 13px;
            line-height: 1.6;
            margin: 0;
        }

        .menu-card-arrow {
            display: block;
            margin-top: 18px;
            color: #a47b13;
            font-size: 13px;
            font-weight: bold;
        }

        /* FOOTER */

        .admin-footer {
            padding: 20px 0 5px;
            border-top: 1px solid #e6eaf1;
            color: #9aa3b2;
            font-size: 12px;
            text-align: center;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .menu-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: var(--sidebar-small);
            }

            .admin-main {
                margin-left: var(--sidebar-small);
            }

            .admin-sidebar-header {
                padding: 0;
                justify-content: center;
            }

            .admin-brand,
            .admin-menu-label,
            .admin-menu-text,
            .logout-text {
                display: none;
            }

            .admin-menu-link {
                justify-content: center;
                padding: 13px 0;
            }

            .logout-button {
                justify-content: center;
                padding: 10px 0;
            }

            .admin-topbar {
                padding: 0 18px;
            }

            .main {
                padding: 25px 18px 35px;
            }
        }

        @media (max-width: 600px) {
            .menu-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .menu-card {
                padding: 19px;
            }

            .admin-topbar {
                padding: 0 16px;
            }

            .main {
                padding: 22px 15px 30px;
            }

            .welcome-box {
                padding: 23px 20px;
            }

            .page-header h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR ADMIN -->

<aside class="admin-sidebar">

    <div class="admin-sidebar-header">
        <div class="admin-logo">O</div>

        <div class="admin-brand">
            Onyx's Laundry
            <small>Admin Panel</small>
        </div>
    </div>

    <nav class="admin-sidebar-menu">

        <div class="admin-menu-label">MENU UTAMA</div>

        <a href="index.php?page=dashboard-admin"
           class="admin-menu-link <?= $currentPage === 'dashboard-admin' ? 'active' : '' ?>">
            <span class="admin-menu-icon">⌂</span>
            <span class="admin-menu-text">Dashboard</span>
        </a>

        <a href="index.php?page=admin-customers"
           class="admin-menu-link <?= $currentPage === 'admin-customers' ? 'active' : '' ?>">
            <span class="admin-menu-icon">♙</span>
            <span class="admin-menu-text">Data Pelanggan</span>
        </a>

        <a href="index.php?page=layanan"
           class="admin-menu-link <?= $currentPage === 'layanan' ? 'active' : '' ?>">
            <span class="admin-menu-icon">▤</span>
            <span class="admin-menu-text">Layanan dan Harga</span>
        </a>

        <a href="index.php?page=admin-orders"
           class="admin-menu-link <?= $currentPage === 'admin-orders' ? 'active' : '' ?>">
            <span class="admin-menu-icon">▣</span>
            <span class="admin-menu-text">Manajemen Pesanan</span>
        </a>

        <a href="index.php?page=admin-payments"
           class="admin-menu-link <?= $currentPage === 'admin-payments' ? 'active' : '' ?>">
            <span class="admin-menu-icon">▧</span>
            <span class="admin-menu-text">Manajemen Pembayaran</span>
        </a>

        <a href="index.php?page=admin-complaints"
           class="admin-menu-link <?= $currentPage === 'admin-complaints' ? 'active' : '' ?>">
            <span class="admin-menu-icon">✉</span>
            <span class="admin-menu-text">Data Komplain</span>
        </a>

    </nav>

    <div class="admin-sidebar-footer">

        <form action="index.php?page=logout" method="POST">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= $csrfToken ?>"
            >

            <button type="submit" class="logout-button">
                <span class="logout-icon">↪</span>
                <span class="logout-text">Keluar dari Akun</span>
            </button>
        </form>

    </div>

</aside>

<!-- MAIN CONTENT -->

<main class="admin-main">

    <div class="admin-topbar">
        <div class="admin-topbar-title">Dashboard Admin</div>
        <div class="admin-topbar-role">Administrator</div>
    </div>

    <div class="main">

        <section class="page-header">
            <h1>Dashboard Admin</h1>
            <p>Kelola aktivitas operasional Onyx's Laundry.</p>
        </section>

        <section class="welcome-box">

            <span class="welcome-label">ADMIN DASHBOARD</span>

            <h2>
                Selamat datang, <?= $namaAdmin ?>!
            </h2>

            <p>
                Kelola data pelanggan, layanan, pesanan, pembayaran,
                dan komplain melalui menu yang tersedia.
            </p>

        </section>

        <section class="menu-section">

            <div class="section-heading">
                <h3>Menu Pengelolaan</h3>
                <p>Pilih menu untuk mengakses fitur administrasi laundry.</p>
            </div>

            <div class="menu-grid">

                <a href="index.php?page=admin-customers" class="menu-card">
                    <div class="menu-card-icon">♙</div>
                    <h3>Data Pelanggan</h3>
                    <p>
                        Melihat dan mengelola informasi pelanggan
                        yang terdaftar.
                    </p>
                    <span class="menu-card-arrow">Buka Menu →</span>
                </a>

                <a href="index.php?page=layanan" class="menu-card">
                    <div class="menu-card-icon">▤</div>
                    <h3>Layanan dan Harga</h3>
                    <p>
                        Mengelola jenis layanan laundry beserta
                        harga yang berlaku.
                    </p>
                    <span class="menu-card-arrow">Buka Menu →</span>
                </a>

                <a href="index.php?page=admin-orders" class="menu-card">
                    <div class="menu-card-icon">▣</div>
                    <h3>Manajemen Pesanan</h3>
                    <p>
                        Mencatat pesanan baru dan mengelola
                        proses pengerjaan laundry.
                    </p>
                    <span class="menu-card-arrow">Buka Menu →</span>
                </a>

                <a href="index.php?page=admin-payments" class="menu-card">
                    <div class="menu-card-icon">▧</div>
                    <h3>Manajemen Pembayaran</h3>
                    <p>
                        Memeriksa pembayaran dan memperbarui
                        status pelunasan pesanan.
                    </p>
                    <span class="menu-card-arrow">Buka Menu →</span>
                </a>

                <a href="index.php?page=admin-complaints" class="menu-card">
                    <div class="menu-card-icon">✉</div>
                    <h3>Data Komplain</h3>
                    <p>
                        Melihat dan menangani keluhan yang
                        disampaikan oleh pelanggan.
                    </p>
                    <span class="menu-card-arrow">Buka Menu →</span>
                </a>

            </div>

        </section>

        <footer class="admin-footer">
            &copy; <?= date('Y') ?> Onyx's Laundry. Management System.
        </footer>

    </div>

</main>

</body>
</html>
