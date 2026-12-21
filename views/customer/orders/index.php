
<?php

$user = Auth::user();

$namaPelanggan = htmlspecialchars(
    $user['nama'] ?? 'Pelanggan',
    ENT_QUOTES,
    'UTF-8'
);

$csrfToken = htmlspecialchars(
    $_SESSION['csrf_token'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

$orders = $orders ?? [];

function customerOrdersEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/*
|--------------------------------------------------------------------------
| Jumlah notifikasi belum dibaca
|--------------------------------------------------------------------------
*/

$unreadCount = 0;

require_once __DIR__ . '/../../../app/Models/Notification.php';

if (
    isset($pdo) &&
    $pdo instanceof PDO &&
    method_exists('Notification', 'getUnreadCount')
) {
    $unreadCount = Notification::getUnreadCount(
        $pdo,
        $user['id_pengguna']
    );
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pesanan Saya - Onyx's Laundry</title>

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

        /* BRAND */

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
            opacity: 1;
            visibility: visible;

            transition: opacity .2s ease, visibility .2s ease;

            line-height: 1.3;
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

        body.sidebar-collapsed .brand-text {
            opacity: 0;
            visibility: hidden;
        }

        /* LABEL SIDEBAR */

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

        body.sidebar-collapsed .sidebar-label {
            opacity: 0;
            visibility: hidden;
        }

        /* MENU SIDEBAR */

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

            opacity: 1;
            visibility: visible;

            transition: opacity .2s ease, visibility .2s ease;
        }

        body.sidebar-collapsed .menu-text {
            opacity: 0;
            visibility: hidden;
        }

        /* NOTIFICATION DOT */

        .notification-link {
            position: relative;
        }

        .notification-dot {
            position: absolute;
            top: 8px;
            right: 9px;

            width: 9px;
            height: 9px;

            background: #ff4545;
            border: 2px solid var(--navy);
            border-radius: 50%;
        }

        /* SIDEBAR BOTTOM */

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

            transition: background .2s ease;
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

            opacity: 1;
            visibility: visible;

            transition: opacity .2s ease, visibility .2s ease;
        }

        body.sidebar-collapsed .toggle-text {
            opacity: 0;
            visibility: hidden;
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

        /* PAGE CONTENT */

        .content-container {
            max-width: 1350px;
            margin: auto;
            padding: 35px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;

            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .page-header h1 {
            color: var(--navy);
            margin: 0 0 7px;
            font-size: 25px;
        }

        .page-header p {
            color: var(--muted);
            margin: 0;
            font-size: 13px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

            background: var(--yellow);
            color: var(--navy);

            padding: 12px 18px;
            border-radius: 9px;

            text-decoration: none;
            font-size: 13px;
            font-weight: bold;

            transition: .2s;
        }

        .btn:hover {
            background: #e8b82f;
            transform: translateY(-2px);
        }

        /* TABLE */

        .table-wrapper {
            background: white;
            border-radius: 15px;
            padding: 22px;

            overflow-x: auto;

            border: 1px solid #edf0f6;
            box-shadow: 0 5px 20px rgba(16, 29, 58, .035);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e8ebf2;
        }

        th {
            color: var(--navy);
            background: #f8f9fc;
            font-size: 12px;
        }

        td {
            color: #566078;
            font-size: 13px;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #fafbfe;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;

            border-radius: 20px;

            background: #fff3cd;
            color: #856404;

            font-size: 11px;
            font-weight: bold;
        }

        .status-payment {
            display: inline-block;
            padding: 6px 11px;

            border-radius: 20px;

            background: #ffe5e5;
            color: #a12626;

            font-size: 11px;
            font-weight: bold;
        }

        .detail-link {
            color: #1d4ed8;
            text-decoration: none;
            font-weight: bold;
            font-size: 12px;
        }

        .detail-link:hover {
            text-decoration: underline;
        }

        .empty {
            text-align: center;
            padding: 45px 20px;
            color: var(--muted);
        }

        .empty-icon {
            font-size: 42px;
            margin-bottom: 12px;
        }

        .empty h3 {
            color: var(--navy);
            margin-bottom: 8px;
        }

        .empty p {
            font-size: 13px;
            margin: 0 0 18px;
        }

        /* FOOTER */

        .page-footer {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            padding: 35px 0 15px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .content-container {
                padding: 25px;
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
                padding: 22px 15px;
            }

            .page-header h1 {
                font-size: 22px;
            }

            .page-header p {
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

            .table-wrapper {
                padding: 12px;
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
                class="sidebar-link"
                title="Dashboard"
                aria-label="Dashboard"
            >
                <span class="menu-icon">🏠</span>
                <span class="menu-text">Dashboard</span>
            </a>

            <a
                href="index.php?page=customer-services"
                class="sidebar-link"
                title="Pesan Laundry"
                aria-label="Pesan Laundry"
            >
                <span class="menu-icon">🧺</span>
                <span class="menu-text">Pesan Laundry</span>
            </a>

            <a
                href="index.php?page=customer-orders"
                class="sidebar-link active"
                title="Pesanan Saya"
                aria-label="Pesanan Saya"
                aria-current="page"
            >
                <span class="menu-icon">📦</span>
                <span class="menu-text">Pesanan Saya</span>
            </a>

            <a
                href="index.php?page=customer-notifications"
                class="sidebar-link notification-link"
                title="Notifikasi"
                aria-label="Notifikasi"
            >
                <span class="menu-icon">🔔</span>
                <span class="menu-text">Notifikasi</span>

                <?php if ($unreadCount > 0): ?>
                    <span class="notification-dot"></span>
                <?php endif; ?>
            </a>

            <a
                href="index.php?page=customer-complaints"
                class="sidebar-link"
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
                aria-expanded="false"
                aria-controls="sidebar"
            >
                <span class="toggle-icon" id="toggleIcon">☰</span>

                <span class="toggle-text" id="toggleText">
                    Perbesar Menu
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
                <strong>Pesanan Saya</strong>
            </div>

            <div class="profile-area">

                <div class="profile-avatar">
                    <?= strtoupper(substr($namaPelanggan, 0, 1)) ?>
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

        <!-- PAGE CONTENT -->

        <main class="content-container">

            <section class="page-header">

                <div>
                    <h1>Pesanan Saya</h1>

                    <p>
                        Daftar seluruh pesanan laundry milikmu.
                    </p>
                </div>

                <a
                    href="index.php?page=customer-order-create"
                    class="btn"
                >
                    + Buat Pesanan
                </a>

            </section>

            <!-- ORDER TABLE -->

            <section class="table-wrapper">

                <?php if (empty($orders)): ?>

                    <div class="empty">

                        <div class="empty-icon">📦</div>

                        <h3>Belum Ada Pesanan</h3>

                        <p>
                            Kamu belum memiliki pesanan laundry.
                        </p>

                        <a
                            href="index.php?page=customer-services"
                            class="btn"
                        >
                            Lihat Layanan
                        </a>

                    </div>

                <?php else: ?>

                    <table>

                        <thead>
                            <tr>
                                <th>Kode Pesanan</th>
                                <th>Tanggal Pesan</th>
                                <th>Total Biaya</th>
                                <th>Status</th>
                                <th>Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($orders as $order): ?>

                                <tr>

                                    <td>
                                        <strong>
                                            <?= customerOrdersEscape(
                                                $order['kode_pesanan']
                                            ) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= customerOrdersEscape(date(
                                            'd-m-Y H:i',
                                            strtotime($order['tanggal_pesan'])
                                        )) ?>
                                    </td>

                                    <td>
                                        Rp<?= number_format(
                                            (float) $order['total_biaya'],
                                            0,
                                            ',',
                                            '.'
                                        ) ?>
                                    </td>

                                    <td>
                                        <span class="status">
                                            <?= customerOrdersEscape(
                                                $order['status']
                                            ) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status-payment">
                                            <?= customerOrdersEscape(
                                                $order['status_bayar']
                                            ) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <a
                                            href="index.php?page=customer-order-detail&id=<?= urlencode($order['id_pesanan']) ?>"
                                            class="detail-link"
                                        >
                                            Lihat Detail
                                        </a>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                <?php endif; ?>

            </section>

            <footer class="page-footer">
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
            document.body.classList.toggle('sidebar-expanded');

            updateSidebar();

        });

        // Halaman selain dashboard dimulai dengan sidebar kecil.
        document.body.classList.add('sidebar-collapsed');
        document.body.classList.remove('sidebar-expanded');

        updateSidebar();
    </script>

</body>
</html>
