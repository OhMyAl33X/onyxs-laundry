
<?php

$user = Auth::user();

$totalPesanan = (int) ($summary['total_pesanan'] ?? 0);
$pesananBelumLunas = (int) ($summary['pesanan_belum_lunas'] ?? 0);
$totalPendapatan = (float) ($summary['total_pembayaran'] ?? 0);

function formatRupiah($nominal): string
{
    return 'Rp ' . number_format((float) $nominal, 0, ',', '.');
}

function formatTanggal($tanggal): string
{
    return date('d/m/Y H:i', strtotime($tanggal));
}

$currentPage = $_GET['page'] ?? 'dashboard-pemilik';

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Pemilik - Onyx's Laundry</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f6fb;
            color: #26334d;
            font-family: Arial, sans-serif;
        }

        .owner-layout {
            min-height: 100vh;
        }

        /* Sidebar */
        .owner-sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #101d3a;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 5px 12px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }

        .sidebar-brand h2 {
            font-size: 19px;
            margin: 0 0 7px;
            color: #f5c542;
        }

        .sidebar-brand p {
            font-size: 12px;
            color: #aeb8cb;
            margin: 0;
        }

        .sidebar-label {
            margin: 25px 12px 12px;
            color: #8996b1;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            color: #c4ccda;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #f5c542;
            color: #101d3a;
            font-weight: bold;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
            border-top: 1px solid rgba(255,255,255,0.12);
        }

        .sidebar-bottom form {
            margin: 0;
        }

        .logout-button {
            width: 100%;
            padding: 12px;
            background: rgba(255,255,255,0.08);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.2s;
        }

        .logout-button:hover {
            background: #d94b4b;
            border-color: #d94b4b;
        }

        /* Konten utama */
        .owner-main {
            min-width: 0;
            margin-left: 245px;
            padding: 32px;
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .top-header h1 {
            color: #101d3a;
            font-size: 25px;
            margin: 0 0 7px;
        }

        .top-header p {
            color: #8490a5;
            font-size: 14px;
            margin: 0;
        }

        .owner-badge {
            background: #fff4ce;
            color: #8b6810;
            padding: 9px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        /* Welcome */
        .welcome-box {
            background: linear-gradient(120deg, #101d3a, #1c3159);
            color: white;
            padding: 27px 30px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .welcome-box h2 {
            margin: 0 0 9px;
            font-size: 21px;
        }

        .welcome-box p {
            margin: 0;
            color: #c4ccda;
            font-size: 14px;
        }

        .welcome-label {
            display: inline-block;
            color: #f5c542;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
        }

        /* Statistik */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            border: 1px solid #e9edf4;
            box-shadow: 0 3px 12px rgba(16,29,58,0.03);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 19px;
            background: #edf1fa;
            color: #263e6b;
        }

        .stat-card:nth-child(2) .stat-icon {
            background: #fff3dc;
            color: #c48a18;
        }

        .stat-card:nth-child(3) .stat-icon {
            background: #e5f5ec;
            color: #25804d;
        }

        .stat-label {
            color: #8993a6;
            font-size: 13px;
        }

        .stat-value {
            color: #101d3a;
            font-size: 25px;
            font-weight: bold;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .stat-description {
            color: #a0a8b7;
            font-size: 12px;
            margin-top: 8px;
        }

        /* Tabel transaksi */
        .transaction-section {
            background: white;
            border: 1px solid #e9edf4;
            border-radius: 13px;
            overflow: hidden;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 22px 24px;
            border-bottom: 1px solid #edf0f5;
        }

        .section-header h3 {
            color: #101d3a;
            font-size: 17px;
            margin: 0 0 6px;
        }

        .section-header p {
            color: #929bad;
            font-size: 12px;
            margin: 0;
        }

        .view-all {
            color: #a47b13;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            white-space: nowrap;
        }

        .view-all:hover {
            color: #101d3a;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .transaction-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .transaction-table th {
            background: #f8f9fc;
            color: #8490a5;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: left;
            padding: 15px 18px;
            white-space: nowrap;
        }

        .transaction-table td {
            padding: 16px 18px;
            border-top: 1px solid #f0f2f6;
            font-size: 12px;
            color: #536078;
            white-space: nowrap;
        }

        .transaction-table tbody tr:hover {
            background: #fafbfe;
        }

        .order-code {
            color: #101d3a;
            font-weight: bold;
        }

        .customer-name {
            color: #34415a;
            font-weight: bold;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-paid {
            background: #e4f5eb;
            color: #25804d;
        }

        .status-unpaid {
            background: #fff1df;
            color: #b47717;
        }

        .status-other {
            background: #edf0f6;
            color: #65718a;
        }

        .empty-data {
            text-align: center;
            padding: 45px 20px !important;
            color: #9aa3b2 !important;
        }

        .empty-data strong {
            display: block;
            color: #536078;
            font-size: 14px;
            margin-bottom: 7px;
        }

        /* Responsive */
        @media (max-width: 1000px) {
            .owner-sidebar {
                width: 210px;
            }

            .owner-main {
                margin-left: 210px;
                padding: 25px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .owner-sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 17px;
            }

            .sidebar-brand {
                padding: 5px 8px 15px;
            }

            .sidebar-label {
                margin: 15px 8px 10px;
            }

            .sidebar-menu {
                flex-direction: row;
                overflow-x: auto;
                gap: 7px;
                padding-bottom: 5px;
            }

            .sidebar-menu a {
                flex-shrink: 0;
                margin: 0;
                padding: 10px 12px;
                font-size: 12px;
            }

            .menu-icon {
                display: none;
            }

            .sidebar-bottom {
                display: none;
            }

            .owner-main {
                margin-left: 0;
                padding: 20px 15px;
            }

            .top-header h1 {
                font-size: 21px;
            }

            .owner-badge {
                display: none;
            }

            .welcome-box {
                padding: 23px 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card {
                padding: 19px;
            }

            .stat-value {
                font-size: 23px;
            }

            .section-header {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="owner-layout">

    <aside class="owner-sidebar">

        <div class="sidebar-brand">
            <h2>ONYX'S LAUNDRY</h2>
            <p>Management System</p>
        </div>

        <div class="sidebar-label">Menu Utama</div>

        <nav class="sidebar-menu">

            <a
                href="index.php?page=dashboard-pemilik"
                class="<?= $currentPage === 'dashboard-pemilik' ? 'active' : '' ?>"
            >
                <span class="menu-icon">⌂</span>
                Dashboard
            </a>

            <a
                href="index.php?page=owner-summary"
                class="<?= $currentPage === 'owner-summary' ? 'active' : '' ?>"
            >
                <span class="menu-icon">▦</span>
                Ringkasan
            </a>

            <a
                href="index.php?page=owner-revenue"
                class="<?= $currentPage === 'owner-revenue' ? 'active' : '' ?>"
            >
                <span class="menu-icon">↗</span>
                Pendapatan
            </a>

            <a
                href="index.php?page=owner-complaints"
                class="<?= $currentPage === 'owner-complaints' ? 'active' : '' ?>"
            >
                <span class="menu-icon">▤</span>
                Pengaduan
            </a>

        </nav>

        <div class="sidebar-bottom">

            <form action="index.php?page=logout" method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >

                <button type="submit" class="logout-button">
                    Keluar dari Akun
                </button>

            </form>

        </div>

    </aside>

    <main class="owner-main">

        <header class="top-header">

            <div>
                <h1>Dashboard Pemilik</h1>
                <p>Pantau aktivitas dan kondisi usaha laundry.</p>
            </div>

            <span class="owner-badge">PEMILIK</span>

        </header>

        <section class="welcome-box">

            <span class="welcome-label">OWNER DASHBOARD</span>

            <h2>
                Selamat datang,
                <?= htmlspecialchars($user['nama'] ?? 'Pemilik', ENT_QUOTES, 'UTF-8') ?>!
            </h2>

            <p>
                Berikut adalah ringkasan aktivitas dan transaksi Onyx's Laundry.
            </p>

        </section>

        <section class="stats-grid">

            <article class="stat-card">

                <div class="stat-top">
                    <span class="stat-label">Total Pesanan</span>
                    <span class="stat-icon">▦</span>
                </div>

                <h2 class="stat-value">
                    <?= number_format($totalPesanan, 0, ',', '.') ?>
                </h2>

                <p class="stat-description">
                    Seluruh pesanan yang tercatat
                </p>

            </article>

            <article class="stat-card">

                <div class="stat-top">
                    <span class="stat-label">Belum Lunas</span>
                    <span class="stat-icon">◷</span>
                </div>

                <h2 class="stat-value">
                    <?= number_format($pesananBelumLunas, 0, ',', '.') ?>
                </h2>

                <p class="stat-description">
                    Pesanan yang belum dibayar penuh
                </p>

            </article>

            <article class="stat-card">

                <div class="stat-top">
                    <span class="stat-label">Total Pendapatan</span>
                    <span class="stat-icon">Rp</span>
                </div>

                <h2 class="stat-value">
                    <?= formatRupiah($totalPendapatan) ?>
                </h2>

                <p class="stat-description">
                    Total pembayaran yang berhasil
                </p>

            </article>

        </section>

        <section class="transaction-section">

            <div class="section-header">

                <div>
                    <h3>Transaksi Terbaru</h3>
                    <p>Menampilkan maksimal 5 transaksi terakhir.</p>
                </div>

                <a href="index.php?page=owner-summary" class="view-all">
                    Lihat Ringkasan →
                </a>

            </div>

            <div class="table-wrapper">

                <table class="transaction-table">

                    <thead>
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total Tagihan</th>
                            <th>Dibayar</th>
                            <th>Status Pesanan</th>
                            <th>Pembayaran</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($transactions)): ?>

                            <tr>
                                <td colspan="7" class="empty-data">
                                    <strong>Belum Ada Transaksi</strong>
                                    Data transaksi akan muncul di sini.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($transactions as $transaction): ?>

                                <?php
                                $statusBayar = $transaction['status_bayar'] ?? '-';

                                $paymentClass = $statusBayar === 'Lunas'
                                    ? 'status-paid'
                                    : 'status-unpaid';
                                ?>

                                <tr>

                                    <td class="order-code">
                                        <?= htmlspecialchars($transaction['kode_pesanan'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td class="customer-name">
                                        <?= htmlspecialchars($transaction['nama_pelanggan'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= !empty($transaction['tanggal_pesan'])
                                            ? formatTanggal($transaction['tanggal_pesan'])
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <?= formatRupiah($transaction['total_biaya'] ?? 0) ?>
                                    </td>

                                    <td>
                                        <?= formatRupiah($transaction['total_dibayar'] ?? 0) ?>
                                    </td>

                                    <td>
                                        <span class="status-badge status-other">
                                            <?= htmlspecialchars($transaction['status'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status-badge <?= $paymentClass ?>">
                                            <?= htmlspecialchars($statusBayar, ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
