
<?php

/**
 * Variabel dari CustomerServiceController.
 *
 * @var array $services
 */

$user = Auth::user();

function customerServiceEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$namaPelanggan = customerServiceEscape($user['nama'] ?? 'Pelanggan');
$csrfToken = customerServiceEscape($_SESSION['csrf_token'] ?? '');

$currentPage = $_GET['page'] ?? 'customer-services';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Layanan Laundry - Onyx's Laundry</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        :root {
            --navy: #101d3a;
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
            min-height: 100vh;
            background: var(--background);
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
            width: var(--sidebar-small);
            height: 100vh;
            padding: 20px 12px;

            background: var(--navy);
            color: white;

            z-index: 1000;

            display: flex;
            flex-direction: column;

            overflow-x: hidden;
            overflow-y: auto;

            box-shadow: 5px 0 25px rgba(16, 29, 58, .08);

            transition: width .3s ease;
        }

        body.sidebar-expanded .sidebar {
            width: var(--sidebar-large);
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
            opacity: 0;
            visibility: hidden;
            line-height: 1.3;
            transition: opacity .25s ease, visibility .25s ease;
        }

        body.sidebar-expanded .brand-text {
            opacity: 1;
            visibility: visible;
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

        .sidebar-label {
            color: #8291ad;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
            padding: 0 10px;
            margin-bottom: 13px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: opacity .25s ease, visibility .25s ease;
        }

        body.sidebar-expanded .sidebar-label {
            opacity: 1;
            visibility: visible;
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
            transition: .25s ease;
        }

        .sidebar-link:hover {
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
            opacity: 0;
            visibility: hidden;
            transition: opacity .25s ease, visibility .25s ease;
        }

        body.sidebar-expanded .menu-text {
            opacity: 1;
            visibility: visible;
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
            transition: .2s;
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
            opacity: 0;
            visibility: hidden;
            white-space: nowrap;
            font-size: 13px;
            transition: opacity .25s ease, visibility .25s ease;
        }

        body.sidebar-expanded .toggle-text {
            opacity: 1;
            visibility: visible;
        }

        /* MAIN CONTENT */

        .main-content {
            min-height: 100vh;
            margin-left: var(--sidebar-small);
            transition: margin-left .3s ease;
        }

        body.sidebar-expanded .main-content {
            margin-left: var(--sidebar-large);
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

        /* SERVICE CONTENT */

        .container {
            max-width: 1350px;
            margin: 0 auto;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .header h1 {
            margin: 0;
            color: #172b4d;
            font-size: 25px;
        }

        .header p {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
        }

        .service-card {
            background: white;
            padding: 24px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border-top: 4px solid var(--yellow);
            transition: .25s ease;
        }

        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(16, 29, 58, .09);
        }

        .service-card h3 {
            margin-top: 0;
            color: #172b4d;
            font-size: 17px;
        }

        .price {
            font-size: 22px;
            font-weight: bold;
            color: #172b4d;
            margin: 15px 0;
        }

        .service-info {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        .service-info p {
            margin: 8px 0;
        }

        .order-button {
            display: block;
            margin-top: 20px;
            padding: 12px;

            background: #172b4d;
            color: white;

            text-align: center;
            text-decoration: none;

            border-radius: 8px;
            font-weight: bold;
            transition: .2s;
        }

        .order-button:hover {
            background: var(--yellow);
            color: #172b4d;
        }

        .main-order-button {
            display: inline-block;
            margin-top: 25px;
            padding: 13px 22px;

            background: var(--yellow);
            color: #172b4d;

            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: .2s;
        }

        .main-order-button:hover {
            background: #e8b82d;
            transform: translateY(-2px);
        }

        .empty {
            background: white;
            padding: 40px 30px;
            border-radius: 12px;
            text-align: center;
            color: #64748b;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .04);
        }

        .empty h3 {
            color: var(--navy);
        }

        .dashboard-footer {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            padding: 35px 0 15px;
        }

        /* RESPONSIVE */

        @media (max-width: 700px) {
            .topbar {
                height: 65px;
                padding: 0 15px;
            }

            .topbar-left small {
                font-size: 10px;
            }

            .topbar-left strong {
                font-size: 13px;
            }

            .container {
                padding: 25px 15px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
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

            .service-grid {
                grid-template-columns: 1fr;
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

            <a href="index.php?page=dashboard-pelanggan"
               class="sidebar-link"
               title="Dashboard"
               aria-label="Dashboard">

                <span class="menu-icon">🏠</span>
                <span class="menu-text">Dashboard</span>

            </a>

            <a href="index.php?page=customer-services"
               class="sidebar-link active"
               title="Pesan Laundry"
               aria-label="Pesan Laundry">

                <span class="menu-icon">🧺</span>
                <span class="menu-text">Pesan Laundry</span>

            </a>

            <a href="index.php?page=customer-orders"
               class="sidebar-link"
               title="Pesanan Saya"
               aria-label="Pesanan Saya">

                <span class="menu-icon">📦</span>
                <span class="menu-text">Pesanan Saya</span>

            </a>

            <a href="index.php?page=customer-notifications"
               class="sidebar-link"
               title="Notifikasi"
               aria-label="Notifikasi">

                <span class="menu-icon">🔔</span>
                <span class="menu-text">Notifikasi</span>

            </a>

            <a href="index.php?page=customer-complaints"
               class="sidebar-link"
               title="Komplain Saya"
               aria-label="Komplain Saya">

                <span class="menu-icon">💬</span>
                <span class="menu-text">Komplain Saya</span>

            </a>

        </nav>

        <div class="sidebar-bottom">

            <button type="button"
                    class="sidebar-toggle"
                    id="sidebarToggle"
                    aria-expanded="false"
                    aria-controls="sidebar">

                <span class="toggle-icon" id="toggleIcon">☰</span>

                <span class="toggle-text" id="toggleText">
                    Perbesar Menu
                </span>

            </button>

        </div>

    </aside>

    <!-- MAIN CONTENT -->

    <div class="main-content">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="topbar-left">

                <small>Onyx's Laundry / Pelanggan</small>

                <strong>Layanan Laundry</strong>

            </div>

            <div class="profile-area">

                <div class="profile-avatar">
                    <?= strtoupper(substr($namaPelanggan, 0, 1)); ?>
                </div>

                <div class="profile-info">

                    <strong><?= $namaPelanggan; ?></strong>

                    <small>Pelanggan</small>

                </div>

                <form action="index.php?page=logout"
                      method="POST"
                      class="logout-form">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= $csrfToken; ?>">

                    <button type="submit" class="logout-btn">
                        Keluar ↗
                    </button>

                </form>

            </div>

        </header>

        <!-- SERVICE LIST -->

        <main class="container">

            <div class="header">

                <div>
                    <h1>Layanan Laundry</h1>

                    <p>
                        Daftar layanan yang tersedia di Onyx's Laundry.
                    </p>
                </div>

            </div>

            <?php if (empty($services)): ?>

                <div class="empty">

                    <h3>Belum Ada Layanan</h3>

                    <p>
                        Saat ini belum tersedia layanan laundry aktif.
                    </p>

                </div>

            <?php else: ?>

                <div class="service-grid">

                    <?php foreach ($services as $service): ?>

                        <div class="service-card">

                            <h3>
                                <?= customerServiceEscape($service['nama']); ?>
                            </h3>

                            <div class="price">
                                Rp <?= number_format(
                                    (float) $service['harga'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </div>

                            <div class="service-info">

                                <p>
                                    Durasi standar:
                                    <?= customerServiceEscape($service['durasi_standar']); ?>
                                    hari
                                </p>

                                <p>
                                    Satuan:
                                    <?= customerServiceEscape($service['satuan']); ?>
                                </p>

                            </div>

                            <a href="index.php?page=customer-order-create"
                               class="order-button">

                                Pesan Sekarang

                            </a>

                        </div>

                    <?php endforeach; ?>

                </div>

                <div style="text-align: center;">

                    <a href="index.php?page=customer-order-create"
                       class="main-order-button">

                        + Buat Pesanan Laundry

                    </a>

                </div>

            <?php endif; ?>

            <footer class="dashboard-footer">

                © <?= date('Y'); ?>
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

            const isExpanded = document.body.classList.contains(
                'sidebar-expanded'
            );

            sidebarToggle.setAttribute(
                'aria-expanded',
                String(isExpanded)
            );

            if (isExpanded) {
                toggleIcon.textContent = '✕';
                toggleText.textContent = 'Perkecil Menu';
            } else {
                toggleIcon.textContent = '☰';
                toggleText.textContent = 'Perbesar Menu';
            }
        }

        // Halaman menu selain Dashboard dimulai dalam kondisi ringkas.
        document.body.classList.remove('sidebar-expanded');

        updateSidebar();

        sidebarToggle.addEventListener('click', function () {

            document.body.classList.toggle('sidebar-expanded');

            updateSidebar();

        });
    </script>

</body>
</html>
