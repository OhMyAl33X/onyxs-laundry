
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
            width: var(--sidebar-small);
            background: var(--navy);
            color: white;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            padding: 20px 12px;
            transition: width .3s ease;
            overflow: hidden;
            box-shadow: 5px 0 25px rgba(16, 29, 58, .08);
        }

        body.sidebar-expanded .sidebar {
            width: var(--sidebar-large);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            height: 48px;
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
            transition: opacity .2s ease;
            line-height: 1.3;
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
            transition: opacity .2s;
        }

        body.sidebar-expanded .sidebar-label {
            opacity: 1;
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
            transition: .25s ease;
            position: relative;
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
            opacity: 0;
            visibility: hidden;
            transition: opacity .2s;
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
            transition: opacity .2s;
        }

        body.sidebar-expanded .toggle-text {
            opacity: 1;
            visibility: visible;
        }

        /* MAIN CONTENT */

        .main-content {
            margin-left: var(--sidebar-small);
            min-height: 100vh;
            transition: margin-left .3s ease;
        }

        body.sidebar-expanded .main-content {
            margin-left: var(--sidebar-large);
        }

        .topbar {
            height: 76px;
            padding: 0 35px;
            background: rgba(255, 255, 255, .9);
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

        .welcome-banner {
            position: relative;
            overflow: hidden;
            min-height: 245px;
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
            width: 170px;
            height: 170px;
            min-width: 170px;
            border-radius: 50%;
            background: rgba(245, 197, 66, .12);
            border: 1px solid rgba(245, 197, 66, .2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 35px;
            position: relative;
            z-index: 2;
        }

        .welcome-decoration span {
            font-size: 75px;
            filter: drop-shadow(0 5px 10px rgba(0,0,0,.2));
        }

        .welcome-banner::before,
        .welcome-banner::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,.07);
        }

        .welcome-banner::before {
            width: 330px;
            height: 330px;
            right: -90px;
            top: -160px;
        }

        .welcome-banner::after {
            width: 220px;
            height: 220px;
            right: 80px;
            bottom: -160px;
        }

        /* SECTION */

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            margin-bottom: 20px;
            gap: 15px;
        }

        .section-heading h2 {
            color: var(--navy);
            font-size: 21px;
            margin: 0 0 6px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .menu-card {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            background: white;
            padding: 25px;
            border: 1px solid #edf0f6;
            border-radius: 17px;
            text-decoration: none;
            color: inherit;
            min-height: 150px;
            position: relative;
            overflow: hidden;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
            animation: fadeUp .6s ease both;
        }

        .menu-card:nth-child(2) {
            animation-delay: .08s;
        }

        .menu-card:nth-child(3) {
            animation-delay: .16s;
        }

        .menu-card:nth-child(4) {
            animation-delay: .24s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            border-color: #f2d77f;
            box-shadow: 0 13px 30px rgba(16, 29, 58, .08);
        }

        .menu-card::after {
            content: "";
            position: absolute;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: #f8f9fc;
            right: -35px;
            bottom: -45px;
            transition: .3s;
        }

        .menu-card:hover::after {
            background: #fff5d4;
            transform: scale(1.5);
        }

        .menu-card-icon {
            width: 55px;
            height: 55px;
            min-width: 55px;
            border-radius: 15px;
            background: #fff5d4;
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .menu-card:nth-child(2) .menu-card-icon {
            background: #eaf0ff;
        }

        .menu-card:nth-child(3) .menu-card-icon {
            background: #e8f7f1;
        }

        .menu-card:nth-child(4) .menu-card-icon {
            background: #fff0ed;
        }

        .menu-card-content {
            position: relative;
            z-index: 1;
            flex: 1;
        }

        .menu-card h3 {
            color: var(--navy);
            font-size: 16px;
            margin: 3px 0 9px;
        }

        .menu-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            margin: 0 0 14px;
        }

        .menu-card-action {
            color: #b38a16;
            font-size: 12px;
            font-weight: bold;
        }

        .menu-card-arrow {
            position: absolute;
            right: 22px;
            top: 27px;
            color: #b5bdca;
            font-size: 19px;
            transition: .2s;
            z-index: 2;
        }

        .menu-card:hover .menu-card-arrow {
            color: var(--navy);
            transform: translateX(4px);
        }

        .dashboard-footer {
            text-align: center;
            padding: 35px 10px 20px;
            color: #a0a9b9;
            font-size: 11px;
        }

        .dashboard-footer strong {
            color: var(--navy);
        }

        /* ANIMATION */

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

        /* MOBILE */

        .sidebar-backdrop {
            display: none;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 0;
                padding: 20px 0;
            }

            body.sidebar-expanded .sidebar {
                width: 250px;
                padding: 20px 12px;
            }

            .main-content,
            body.sidebar-expanded .main-content {
                margin-left: 0;
            }

            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(10, 20, 40, .4);
                z-index: 900;
            }

            body.sidebar-expanded .sidebar-backdrop {
                display: block;
            }

            .topbar {
                padding: 0 17px;
                height: 68px;
            }

            .content-container {
                padding: 22px 16px;
            }

            .welcome-banner {
                padding: 28px 23px;
                min-height: 210px;
                border-radius: 17px;
            }

            .welcome-decoration {
                display: none;
            }

            .welcome-banner h1 {
                font-size: 26px;
            }

            .welcome-banner p {
                font-size: 12px;
            }

            .menu-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .menu-card {
                min-height: 135px;
                padding: 20px;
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

    <div class="sidebar-label">MENU UTAMA</div>

    <nav class="sidebar-menu">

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
            <span class="toggle-text">Perbesar Menu</span>
        </button>

    </div>

</aside>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <!-- TOPBAR -->
    <header class="topbar">

        <div class="topbar-left">
            <small>Onyx's Laundry / Pelanggan</small>
            <strong>Dashboard Pelanggan</strong>
        </div>

        <div class="profile-area">

            <div class="profile-avatar">
                <?= strtoupper(substr($namaPelanggan, 0, 1)) ?>
            </div>

            <div class="profile-info">
                <strong><?= $namaPelanggan ?></strong>
                <small>Pelanggan</small>
            </div>

            <form action="index.php?page=logout"
                  method="POST"
                  class="logout-form">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= $csrfToken ?>">

                <button type="submit" class="logout-btn">
                    Keluar ↗
                </button>

            </form>

        </div>

    </header>

    <!-- DASHBOARD CONTENT -->
    <main class="content-container">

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
                <span>🧺</span>
            </div>

        </section>

        <section>

            <div class="section-heading">
                <div>
                    <h2>Jelajahi Layanan</h2>
                    <p>Pilih menu yang ingin kamu gunakan.</p>
                </div>
            </div>

            <div class="menu-grid">

                <!-- PESAN LAUNDRY -->
                <a href="index.php?page=customer-services"
                   class="menu-card">

                    <div class="menu-card-icon">🧺</div>

                    <div class="menu-card-content">
                        <h3>Pesan Laundry</h3>

                        <p>
                            Lihat berbagai layanan laundry,
                            pilihan paket, dan harga yang tersedia.
                        </p>

                        <span class="menu-card-action">
                            Lihat Layanan →
                        </span>
                    </div>

                    <span class="menu-card-arrow">↗</span>

                </a>

                <!-- PESANAN SAYA -->
                <a href="index.php?page=customer-orders"
                   class="menu-card">

                    <div class="menu-card-icon">📦</div>

                    <div class="menu-card-content">
                        <h3>Pesanan Saya</h3>

                        <p>
                            Pantau pesanan laundry dan lihat
                            perkembangan proses pencucian.
                        </p>

                        <span class="menu-card-action">
                            Buka Pesanan →
                        </span>
                    </div>

                    <span class="menu-card-arrow">↗</span>

                </a>

                <!-- NOTIFIKASI -->
                <a href="index.php?page=customer-notifications"
                   class="menu-card">

                    <div class="menu-card-icon">🔔</div>

                    <div class="menu-card-content">
                        <h3>Notifikasi</h3>

                        <p>
                            Lihat pemberitahuan terbaru mengenai
                            pesanan dan informasi laundry.
                        </p>

                        <span class="menu-card-action">
                            Lihat Notifikasi →
                        </span>
                    </div>

                    <span class="menu-card-arrow">↗</span>

                </a>

                <!-- KOMPLAIN -->
                <a href="index.php?page=customer-complaints"
                   class="menu-card">

                    <div class="menu-card-icon">💬</div>

                    <div class="menu-card-content">
                        <h3>Komplain Saya</h3>

                        <p>
                            Sampaikan kendala atau keluhan
                            dan pantau status penanganannya.
                        </p>

                        <span class="menu-card-action">
                            Lihat Komplain →
                        </span>
                    </div>

                    <span class="menu-card-arrow">↗</span>

                </a>

            </div>

        </section>

        <footer class="dashboard-footer">
            © <?= date('Y') ?> <strong>Onyx's Laundry</strong>.
            Laundry lebih mudah, hidup lebih praktis.
        </footer>

    </main>

</div>

<script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');
    const toggleIcon = document.getElementById('toggleIcon');

    function toggleSidebar() {
        document.body.classList.toggle('sidebar-expanded');

        const isExpanded = document.body.classList.contains('sidebar-expanded');

        sidebarToggle.setAttribute('aria-expanded', isExpanded);
        toggleIcon.textContent = isExpanded ? '✕' : '☰';
    }

    sidebarToggle.addEventListener('click', toggleSidebar);

    sidebarBackdrop.addEventListener('click', function () {
        document.body.classList.remove('sidebar-expanded');
        sidebarToggle.setAttribute('aria-expanded', 'false');
        toggleIcon.textContent = '☰';
    });

    // Tutup sidebar setelah memilih menu pada perangkat mobile.
    document.querySelectorAll('.sidebar-link').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 700) {
                document.body.classList.remove('sidebar-expanded');
                sidebarToggle.setAttribute('aria-expanded', 'false');
                toggleIcon.textContent = '☰';
            }
        });
    });
</script>

</body>
</html>
