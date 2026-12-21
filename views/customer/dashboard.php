
<?php

$user = Auth::user();

$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$namaAsli = $user['nama'] ?? 'Pelanggan';
$namaPelanggan = $escape($namaAsli);
$csrfToken = $escape($_SESSION['csrf_token'] ?? '');
$currentPage = $_GET['page'] ?? 'dashboard-pelanggan';

$services = [];
$orders = [];
$notifications = [];
$complaints = [];

try {

    require_once __DIR__ . '/../../config/database.php';

    require_once __DIR__ . '/../../app/Models/CustomerService.php';
    require_once __DIR__ . '/../../app/Models/CustomerOrder.php';
    require_once __DIR__ . '/../../app/Models/Notification.php';
    require_once __DIR__ . '/../../app/Models/Complaint.php';

    $idPelanggan = (string) ($user['id_pengguna'] ?? '');

    if ($idPelanggan !== '') {

        $services = array_slice(
            CustomerService::getActiveServices($pdo),
            0,
            3
        );

        $orders = array_slice(
            CustomerOrder::getAllByCustomer($pdo, $idPelanggan),
            0,
            1
        );

        $notifications = array_slice(
            Notification::getAllByCustomer($pdo, $idPelanggan),
            0,
            2
        );

        $complaints = array_slice(
            Complaint::getByCustomer($pdo, $idPelanggan),
            0,
            1
        );
    }

} catch (Throwable $e) {

    error_log('Gagal memuat dashboard pelanggan: ' . $e->getMessage());
}

$formatRupiah = static function ($angka): string {
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
};

$formatTanggal = static function ($tanggal): string {

    if (empty($tanggal)) {
        return '-';
    }

    $timestamp = strtotime($tanggal);

    return $timestamp === false
        ? '-'
        : date('d M Y, H:i', $timestamp);
};

$statusClass = static function ($status): string {

    $status = strtolower(trim((string) $status));

    if (in_array($status, ['siap diambil', 'diambil', 'selesai', 'ditangani'], true)) {
        return 'status-success';
    }

    if (in_array($status, ['menunggu', 'diajukan', 'pending'], true)) {
        return 'status-warning';
    }

    if (in_array($status, ['dicuci', 'dikeringkan', 'disetrika', 'diproses'], true)) {
        return 'status-process';
    }

    if (in_array($status, ['ditolak', 'dibatalkan'], true)) {
        return 'status-danger';
    }

    return 'status-neutral';
};

$inisial = strtoupper(substr((string) $namaAsli, 0, 1));

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Pelanggan - Onyx's Laundry</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>

        :root {
            --navy: #101d3a;
            --navy-light: #1c3158;
            --yellow: #f5c542;
            --background: #f5f7fc;
            --text: #26334d;
            --muted: #8490a5;
            --sidebar-small: 76px;
            --sidebar-large: 250px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            min-height: 100vh;
            color: var(--text);
            font-family: Arial, sans-serif;
            overflow-x: hidden;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-large);
            height: 100vh;
            background: var(--navy);
            color: white;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            padding: 20px 12px;
            overflow-x: hidden;
            overflow-y: auto;
            box-shadow: 5px 0 25px rgba(16, 29, 58, .08);
            transition: width .3s ease;
        }

        body.sidebar-collapsed .sidebar {
            width: var(--sidebar-small);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            height: 48px;
            min-height: 48px;
            margin-bottom: 38px;
            padding-left: 5px;
            white-space: nowrap;
        }

        .brand-icon {
            width: 42px;
            min-width: 42px;
            height: 42px;
            border-radius: 13px;
            background: var(--yellow);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: bold;
        }

        .brand-text {
            line-height: 1.3;
            transition: opacity .2s ease, visibility .2s ease;
        }

        .brand-text strong {
            display: block;
            font-size: 15px;
            letter-spacing: .5px;
        }

        .brand-text small {
            color: #aebbd2;
            font-size: 10px;
            letter-spacing: 1.5px;
        }

        body.sidebar-collapsed .brand-text,
        body.sidebar-collapsed .sidebar-label,
        body.sidebar-collapsed .menu-text,
        body.sidebar-collapsed .toggle-text {
            opacity: 0;
            visibility: hidden;
        }

        .sidebar-label {
            color: #8291ad;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
            padding: 0 10px;
            margin-bottom: 13px;
            white-space: nowrap;
            transition: opacity .2s ease, visibility .2s ease;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 15px;
            min-height: 49px;
            padding: 0 12px;
            border-radius: 12px;
            color: #c1cce0;
            text-decoration: none;
            white-space: nowrap;
            position: relative;
            transition: background .25s ease, color .25s ease;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: rgba(255, 255, 255, .11);
            color: white;
        }

        .sidebar-link.active {
            background: rgba(245, 197, 66, .16);
            color: var(--yellow);
        }

        .sidebar-link.active::before {
            content: "";
            position: absolute;
            left: -12px;
            top: 11px;
            height: 27px;
            width: 4px;
            border-radius: 0 5px 5px 0;
            background: var(--yellow);
        }

        .menu-icon {
            min-width: 25px;
            width: 25px;
            text-align: center;
            font-size: 20px;
        }

        .menu-text {
            font-size: 13px;
            font-weight: 600;
            transition: opacity .2s ease, visibility .2s ease;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, .1);
        }

        .sidebar-toggle {
            width: 100%;
            min-height: 45px;
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 0 12px;
            border: 0;
            border-radius: 12px;
            background: transparent;
            color: #c1cce0;
            cursor: pointer;
            text-align: left;
        }

        .sidebar-toggle:hover {
            background: rgba(255, 255, 255, .1);
            color: white;
        }

        .toggle-icon {
            width: 25px;
            min-width: 25px;
            text-align: center;
            font-size: 20px;
        }

        .toggle-text {
            white-space: nowrap;
            font-size: 13px;
            transition: opacity .2s ease, visibility .2s ease;
        }

        /* MAIN CONTENT */

        .main-content {
            min-height: 100vh;
            margin-left: var(--sidebar-large);
            transition: margin-left .3s ease;
        }

        body.sidebar-collapsed .main-content {
            margin-left: var(--sidebar-small);
        }

        /* TOPBAR */

        .topbar {
            height: 76px;
            padding: 0 35px;
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(12px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #edf0f6;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-left small {
            color: var(--muted);
            font-size: 12px;
        }

        .topbar-left strong {
            display: block;
            color: var(--navy);
            font-size: 15px;
            margin-top: 4px;
        }

        .profile-area {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #fff1bd;
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
        }

        .profile-info strong {
            display: block;
            color: var(--navy);
            font-size: 13px;
        }

        .profile-info small {
            color: var(--muted);
            font-size: 11px;
        }

        .logout-form {
            margin-left: 10px;
        }

        .logout-btn {
            border: 1px solid #f0dada;
            background: #fff6f6;
            color: #c44c4c;
            border-radius: 9px;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .logout-btn:hover {
            background: #ffe8e8;
            transform: translateY(-2px);
        }

        /* CONTENT */

        .content-container {
            max-width: 1350px;
            margin: auto;
            padding: 35px;
        }

        /* WELCOME */

        .welcome-banner {
            position: relative;
            overflow: hidden;
            min-height: 220px;
            padding: 38px 42px;
            border-radius: 22px;
            background: linear-gradient(120deg, #101d3a, #243e6b);
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 35px;
            box-shadow: 0 12px 30px rgba(16, 29, 58, .12);
            animation: fadeUp .6s ease both;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
            max-width: 600px;
        }

        .welcome-tag {
            display: inline-block;
            padding: 7px 13px;
            background: rgba(245, 197, 66, .15);
            color: var(--yellow);
            border: 1px solid rgba(245, 197, 66, .3);
            border-radius: 30px;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-bottom: 18px;
        }

        .welcome-banner h1 {
            font-size: clamp(25px, 3vw, 34px);
            margin: 0 0 12px;
            line-height: 1.3;
        }

        .welcome-banner h1 span {
            color: var(--yellow);
        }

        .welcome-banner p {
            color: #c3cee2;
            font-size: 14px;
            line-height: 1.8;
            margin: 0;
            max-width: 490px;
        }

        .welcome-decoration {
            width: 150px;
            height: 150px;
            min-width: 150px;
            border-radius: 50%;
            background: rgba(245, 197, 66, .12);
            border: 1px solid rgba(245, 197, 66, .2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 68px;
        }

        /* PREVIEW SECTION */

        .preview-section {
            margin-bottom: 28px;
            background: white;
            border: 1px solid #edf0f6;
            border-radius: 17px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(16, 29, 58, .035);
            animation: fadeUp .5s ease both;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .section-icon {
            width: 45px;
            height: 45px;
            min-width: 45px;
            border-radius: 13px;
            background: #fff7dc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .section-heading h2 {
            margin: 0 0 6px;
            color: var(--navy);
            font-size: 18px;
        }

        .section-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
        }

        /* SERVICE */

        .service-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .service-item {
            padding: 19px;
            border: 1px solid #edf0f6;
            border-radius: 13px;
            background: #fbfcff;
            transition: .2s;
        }

        .service-item:hover {
            border-color: #e8d48a;
            transform: translateY(-3px);
        }

        .service-item h3 {
            margin: 0 0 10px;
            color: var(--navy);
            font-size: 14px;
        }

        .service-price {
            color: #b28a16;
            font-size: 15px;
            font-weight: bold;
        }

        .service-unit {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-top: 6px;
        }

        /* ORDER AND COMPLAINT */

        .preview-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 17px;
            border: 1px solid #edf0f6;
            border-radius: 13px;
            background: #fbfcff;
        }

        .preview-item-info {
            min-width: 0;
        }

        .preview-item-info strong {
            display: block;
            color: var(--navy);
            font-size: 14px;
            margin-bottom: 7px;
        }

        .preview-item-info small {
            display: block;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .preview-item-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 9px;
        }

        .preview-price {
            color: var(--navy);
            font-size: 13px;
            font-weight: bold;
        }

        /* STATUS */

        .status-badge {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-success {
            background: #e5f8ed;
            color: #23834b;
        }

        .status-warning {
            background: #fff5d9;
            color: #a67a08;
        }

        .status-process {
            background: #e7f0ff;
            color: #3768b5;
        }

        .status-danger {
            background: #ffe8e8;
            color: #c44c4c;
        }

        .status-neutral {
            background: #edf0f6;
            color: #657187;
        }

        /* EMPTY STATE */

        .empty-state {
            padding: 27px 15px;
            text-align: center;
            background: #fbfcff;
            border: 1px dashed #dce2ed;
            border-radius: 13px;
        }

        .empty-state-icon {
            display: block;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .empty-state strong {
            display: block;
            color: var(--navy);
            font-size: 13px;
            margin-bottom: 6px;
        }

        .empty-state p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        /* DETAIL LINK */

        .detail-link {
            color: #b28a16;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
        }

        .detail-link:hover {
            color: var(--navy);
        }

        /* NOTIFICATION */

        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 15px;
            border: 1px solid #edf0f6;
            border-radius: 12px;
            background: #fbfcff;
        }

        .notification-item + .notification-item {
            margin-top: 10px;
        }

        .notification-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 11px;
            background: #fff7dc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .notification-content {
            min-width: 0;
        }

        .notification-content p {
            margin: 0 0 7px;
            color: var(--text);
            font-size: 12px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .notification-content small {
            color: var(--muted);
            font-size: 10px;
        }

        /* COMPLAINT */

        .complaint-content {
            color: var(--text);
            font-size: 12px;
            line-height: 1.8;
            margin: 10px 0;
            overflow-wrap: anywhere;
        }

        /* FOOTER */

        .dashboard-footer {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            padding: 15px 0 25px;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {

            .content-container {
                padding: 25px;
            }

            .welcome-banner {
                padding: 30px;
            }

            .welcome-decoration {
                width: 120px;
                height: 120px;
                min-width: 120px;
                font-size: 50px;
            }

            .service-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {

            .topbar {
                height: 65px;
                padding: 0 16px;
            }

            .topbar-left small {
                font-size: 10px;
            }

            .topbar-left strong {
                font-size: 13px;
            }

            .content-container {
                padding: 20px 15px;
            }

            .welcome-banner {
                min-height: auto;
                padding: 27px 23px;
                border-radius: 17px;
            }

            .welcome-decoration {
                display: none;
            }

            .welcome-banner h1 {
                font-size: 25px;
            }

            .welcome-banner p {
                font-size: 12px;
            }

            .profile-info {
                display: none;
            }

            .logout-form {
                margin-left: 0;
            }

            .logout-btn {
                padding: 9px 11px;
            }

            .preview-section {
                padding: 18px;
                margin-bottom: 18px;
            }

            .section-heading h2 {
                font-size: 15px;
            }

            .section-heading p {
                font-size: 10px;
            }

            .section-icon {
                width: 39px;
                height: 39px;
                min-width: 39px;
                font-size: 19px;
            }

            .service-list {
                grid-template-columns: 1fr;
            }

            .preview-item {
                align-items: flex-start;
                padding: 13px;
            }

            .preview-item-info strong {
                font-size: 12px;
            }

            .preview-item-right {
                gap: 7px;
            }

            .status-badge {
                font-size: 9px;
                padding: 6px 8px;
            }

            .profile-area {
                gap: 8px;
            }
        }

        @media (max-width: 380px) {

            .section-title {
                gap: 8px;
            }

            .section-heading p {
                max-width: 190px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid var(--yellow);
            outline-offset: 3px;
        }

    </style>

</head>

<body>

    <!-- SIDEBAR -->

    <aside class="sidebar" id="sidebar">

        <div class="sidebar-brand">

            <div class="brand-icon">O</div>

            <div class="brand-text">
                <strong>ONYX'S LAUNDRY</strong>
                <small>LAUNDRY SERVICE</small>
            </div>

        </div>

        <div class="sidebar-label">
            MENU UTAMA
        </div>

        <nav class="sidebar-menu">

            <a
                href="index.php?page=dashboard-pelanggan"
                class="sidebar-link <?= $currentPage === 'dashboard-pelanggan' ? 'active' : '' ?>"
                title="Dashboard"
                aria-label="Dashboard"
            >
                <span class="menu-icon">🏠</span>
                <span class="menu-text">Dashboard</span>
            </a>

            <a
                href="index.php?page=customer-services"
                class="sidebar-link <?= $currentPage === 'customer-services' ? 'active' : '' ?>"
                title="Pesan Laundry"
                aria-label="Pesan Laundry"
            >
                <span class="menu-icon">🧺</span>
                <span class="menu-text">Pesan Laundry</span>
            </a>

            <a
                href="index.php?page=customer-orders"
                class="sidebar-link <?= $currentPage === 'customer-orders' ? 'active' : '' ?>"
                title="Pesanan Saya"
                aria-label="Pesanan Saya"
            >
                <span class="menu-icon">📦</span>
                <span class="menu-text">Pesanan Saya</span>
            </a>

            <a
                href="index.php?page=customer-notifications"
                class="sidebar-link <?= $currentPage === 'customer-notifications' ? 'active' : '' ?>"
                title="Notifikasi"
                aria-label="Notifikasi"
            >
                <span class="menu-icon">🔔</span>
                <span class="menu-text">Notifikasi</span>
            </a>

            <a
                href="index.php?page=customer-complaints"
                class="sidebar-link <?= $currentPage === 'customer-complaints' ? 'active' : '' ?>"
                title="Komplain Saya"
                aria-label="Komplain Saya"
            >
                <span class="menu-icon">💬</span>
                <span class="menu-text">Komplain Saya</span>
            </a>

        </nav>

        <div class="sidebar-bottom">

            <button
                type="button"
                class="sidebar-toggle"
                id="sidebarToggle"
                aria-expanded="true"
                aria-controls="sidebar"
            >
                <span class="toggle-icon" id="toggleIcon">✕</span>

                <span class="toggle-text" id="toggleText">
                    Perkecil Menu
                </span>
            </button>

        </div>

    </aside>

    <!-- MAIN CONTENT -->

    <div class="main-content" id="mainContent">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="topbar-left">

                <small>Onyx's Laundry / Pelanggan</small>

                <strong>Dashboard Pelanggan</strong>

            </div>

            <div class="profile-area">

                <div class="profile-avatar">
                    <?= $escape($inisial) ?>
                </div>

                <div class="profile-info">

                    <strong><?= $namaPelanggan ?></strong>

                    <small>Pelanggan</small>

                </div>

                <form
                    action="index.php?page=logout"
                    method="POST"
                    class="logout-form"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= $csrfToken ?>"
                    >

                    <button type="submit" class="logout-btn">
                        Keluar ↗
                    </button>

                </form>

            </div>

        </header>

        <main class="content-container">

            <!-- WELCOME -->

            <section class="welcome-banner">

                <div class="welcome-content">

                    <span class="welcome-tag">
                        CUSTOMER DASHBOARD
                    </span>

                    <h1>
                        Halo, <span><?= $namaPelanggan ?></span>!
                    </h1>

                    <p>
                        Selamat datang di Onyx's Laundry.
                        Nikmati layanan laundry yang praktis dan mudah.
                        Pesan layanan, pantau proses cucian, dan dapatkan
                        informasi pesanan melalui dashboard ini.
                    </p>

                </div>

                <div class="welcome-decoration">
                    🧺
                </div>

            </section>

            <!-- LAYANAN LAUNDRY -->

            <section class="preview-section">

                <div class="section-heading">

                    <div class="section-title">

                        <div class="section-icon">🧺</div>

                        <div>
                            <h2>Layanan Laundry</h2>
                            <p>Beberapa layanan yang tersedia untukmu.</p>
                        </div>

                    </div>

                </div>

                <?php if (!empty($services)): ?>

                    <div class="service-list">

                        <?php foreach ($services as $service): ?>

                            <div class="service-item">

                                <h3>
                                    <?= $escape($service['nama']) ?>
                                </h3>

                                <div class="service-price">
                                    <?= $formatRupiah($service['harga']) ?>
                                </div>

                                <span class="service-unit">
                                    per <?= $escape($service['satuan']) ?>

                                    <?php if (!empty($service['durasi_standar'])): ?>
                                        · <?= $escape($service['durasi_standar']) ?>
                                    <?php endif; ?>
                                </span>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <div class="empty-state">

                        <span class="empty-state-icon">🧺</span>

                        <strong>Belum ada layanan tersedia</strong>

                        <p>
                            Saat ini belum ada layanan laundry aktif.
                        </p>

                    </div>

                <?php endif; ?>

            </section>

            <!-- PESANAN TERBARU -->

            <section class="preview-section">

                <div class="section-heading">

                    <div class="section-title">

                        <div class="section-icon">📦</div>

                        <div>
                            <h2>Pesanan Terbaru</h2>
                            <p>Pantau perkembangan pesanan laundry-mu.</p>
                        </div>

                    </div>

                </div>

                <?php if (!empty($orders)): ?>

                    <?php foreach ($orders as $order): ?>

                        <div class="preview-item">

                            <div class="preview-item-info">

                                <strong>
                                    <?= $escape($order['kode_pesanan']) ?>
                                </strong>

                                <small>
                                    Tanggal pesan:
                                    <?= $formatTanggal($order['tanggal_pesan']) ?>
                                </small>

                                <small>
                                    Estimasi selesai:
                                    <?= $formatTanggal($order['estimasi_selesai']) ?>
                                </small>

                            </div>

                            <div class="preview-item-right">

                                <span class="status-badge <?= $statusClass($order['status']) ?>">
                                    <?= $escape($order['status']) ?>
                                </span>

                                <span class="preview-price">
                                    <?= $formatRupiah($order['total_biaya']) ?>
                                </span>

                                <a
                                    href="index.php?page=customer-order-detail&id=<?= urlencode($order['id_pesanan']) ?>"
                                    class="detail-link"
                                >
                                    Detail →
                                </a>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="empty-state">

                        <span class="empty-state-icon">📦</span>

                        <strong>Belum ada pesanan</strong>

                        <p>
                            Kamu belum memiliki pesanan laundry.
                            Silakan pilih layanan untuk mulai memesan.
                        </p>

                    </div>

                <?php endif; ?>

            </section>

            <!-- NOTIFIKASI TERBARU -->

            <section class="preview-section">

                <div class="section-heading">

                    <div class="section-title">

                        <div class="section-icon">🔔</div>

                        <div>
                            <h2>Notifikasi Terbaru</h2>
                            <p>Informasi terbaru mengenai pesananmu.</p>
                        </div>

                    </div>

                </div>

                <?php if (!empty($notifications)): ?>

                    <?php foreach ($notifications as $notification): ?>

                        <div class="notification-item">

                            <div class="notification-icon">
                                🔔
                            </div>

                            <div class="notification-content">

                                <p>
                                    <?= $escape($notification['isi']) ?>
                                </p>

                                <small>

                                    <?php if (!empty($notification['kode_pesanan'])): ?>

                                        Pesanan:
                                        <?= $escape($notification['kode_pesanan']) ?>
                                        ·

                                    <?php endif; ?>

                                    <?= $formatTanggal(
                                        $notification['waktu_notifikasi']
                                        ?? $notification['waktu_kirim']
                                    ) ?>

                                </small>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="empty-state">

                        <span class="empty-state-icon">🔔</span>

                        <strong>Belum ada notifikasi</strong>

                        <p>
                            Notifikasi terbaru akan muncul di bagian ini.
                        </p>

                    </div>

                <?php endif; ?>

            </section>

            <!-- KOMPLAIN TERBARU -->

            <section class="preview-section">

                <div class="section-heading">

                    <div class="section-title">

                        <div class="section-icon">💬</div>

                        <div>
                            <h2>Komplain Terbaru</h2>
                            <p>Pantau penanganan keluhan yang kamu ajukan.</p>
                        </div>

                    </div>

                </div>

                <?php if (!empty($complaints)): ?>

                    <?php foreach ($complaints as $complaint): ?>

                        <div class="preview-item">

                            <div class="preview-item-info">

                                <strong>
                                    <?= $escape($complaint['kode_pesanan'] ?? 'Komplain Umum') ?>
                                </strong>

                                <div class="complaint-content">
                                    <?= nl2br($escape($complaint['isi'])) ?>
                                </div>

                                <small>
                                    Diajukan:
                                    <?= $formatTanggal($complaint['waktu_pengajuan']) ?>
                                </small>

                            </div>

                            <div class="preview-item-right">

                                <span class="status-badge <?= $statusClass($complaint['status_penanganan']) ?>">
                                    <?= $escape($complaint['status_penanganan']) ?>
                                </span>

                                <a
                                    href="index.php?page=customer-complaint-detail&id=<?= urlencode($complaint['id_komplain']) ?>"
                                    class="detail-link"
                                >
                                    Detail →
                                </a>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="empty-state">

                        <span class="empty-state-icon">💬</span>

                        <strong>Belum ada komplain</strong>

                        <p>
                            Kamu belum pernah mengajukan komplain.
                            Jika mengalami kendala, kamu bisa menyampaikannya
                            melalui menu Komplain Saya.
                        </p>

                    </div>

                <?php endif; ?>

            </section>

            <!-- FOOTER -->

            <footer class="dashboard-footer">

                © <?= date('Y') ?>
                <strong>Onyx's Laundry</strong>.
                Laundry lebih mudah, hidup lebih praktis.

            </footer>

        </main>

    </div>

    <!-- SIDEBAR SCRIPT -->

    <script>

        const sidebarToggle = document.getElementById('sidebarToggle');
        const toggleIcon = document.getElementById('toggleIcon');
        const toggleText = document.getElementById('toggleText');

        function updateSidebar() {

            const isCollapsed = document.body.classList.contains(
                'sidebar-collapsed'
            );

            sidebarToggle.setAttribute(
                'aria-expanded',
                String(!isCollapsed)
            );

            if (isCollapsed) {

                toggleIcon.textContent = '☰';
                toggleText.textContent = 'Perbesar Menu';

            } else {

                toggleIcon.textContent = '✕';
                toggleText.textContent = 'Perkecil Menu';

            }
        }

        sidebarToggle.addEventListener('click', function () {

            document.body.classList.toggle('sidebar-collapsed');

            updateSidebar();

        });

        document.body.classList.remove('sidebar-collapsed');

        updateSidebar();

    </script>

</body>
</html>
