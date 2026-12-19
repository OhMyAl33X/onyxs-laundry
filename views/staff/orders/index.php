
<?php

$user = Auth::user();

$orders = $orders ?? [];

function staffEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Menghitung jumlah pesanan berdasarkan status.
$totalPesanan = count($orders);
$menunggu = 0;
$dikerjakan = 0;
$selesai = 0;

foreach ($orders as $order) {
    $status = $order['status'] ?? '';

    if ($status === 'Menunggu') {
        $menunggu++;
    } elseif ($status === 'Diambil') {
        $selesai++;
    } else {
        $dikerjakan++;
    }
}

$statusClass = [
    'Menunggu' => 'waiting',
    'Dicuci' => 'process',
    'Dikeringkan' => 'process',
    'Disetrika' => 'process',
    'Siap Diambil' => 'ready',
    'Diambil' => 'completed'
];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Petugas - Onyx's Laundry</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f7fb;
            font-family: Arial, sans-serif;
            color: #26344d;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #14213d;
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            padding: 0 12px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }

        .brand h2 {
            margin: 0;
            color: #fca311;
            font-size: 21px;
        }

        .brand p {
            margin: 7px 0 0;
            color: #aab5c8;
            font-size: 12px;
        }

        .menu-title {
            margin: 30px 12px 12px;
            color: #8997af;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .nav-menu a {
            padding: 13px 14px;
            color: #cbd3e1;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: #263957;
            color: #fca311;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,0.12);
            padding-top: 20px;
        }

        .user-info {
            padding: 0 10px 18px;
            font-size: 13px;
            color: #cbd3e1;
        }

        .user-info strong {
            display: block;
            color: white;
            margin-bottom: 5px;
        }

        .logout {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #fca311;
            color: #14213d;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .logout:hover {
            background: #e89400;
        }

        .main-content {
            margin-left: 245px;
            padding: 35px;
            min-height: 100vh;
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .top-header h1 {
            margin: 0 0 8px;
            color: #14213d;
            font-size: 27px;
        }

        .top-header p {
            margin: 0;
            color: #8490a3;
            font-size: 14px;
        }

        .role-badge {
            background: #fff0d1;
            color: #9b6500;
            padding: 9px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .welcome-card {
            background: linear-gradient(120deg, #14213d, #263957);
            padding: 27px;
            border-radius: 14px;
            color: white;
            margin-bottom: 25px;
            box-shadow: 0 5px 18px rgba(20,33,61,0.12);
        }

        .welcome-card h2 {
            margin: 0 0 10px;
            font-size: 21px;
        }

        .welcome-card p {
            margin: 0;
            color: #d0d8e6;
            font-size: 14px;
            line-height: 1.6;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 14px rgba(0,0,0,0.04);
            border: 1px solid #edf0f5;
        }

        .stat-card small {
            display: block;
            color: #8490a3;
            margin-bottom: 12px;
            font-size: 13px;
        }

        .stat-card strong {
            font-size: 28px;
            color: #14213d;
        }

        .stat-card .description {
            display: block;
            margin-top: 8px;
            color: #9aa4b4;
            font-size: 12px;
        }

        .table-card {
            background: white;
            border-radius: 13px;
            padding: 23px;
            box-shadow: 0 3px 14px rgba(0,0,0,0.04);
            border: 1px solid #edf0f5;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .table-header h2 {
            margin: 0;
            color: #14213d;
            font-size: 18px;
        }

        .table-header span {
            color: #8994a6;
            font-size: 12px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th,
        td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        th {
            background: #f7f9fc;
            color: #68758a;
            font-size: 12px;
            font-weight: bold;
        }

        td {
            color: #455269;
        }

        tbody tr:hover {
            background: #fafbfd;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .waiting {
            background: #fff2d6;
            color: #946200;
        }

        .process {
            background: #e5edff;
            color: #315da8;
        }

        .ready {
            background: #dff5e8;
            color: #247747;
        }

        .completed {
            background: #e9eaf0;
            color: #626b7b;
        }

        .detail-button {
            display: inline-block;
            padding: 8px 13px;
            background: #fca311;
            color: #14213d;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 12px;
            transition: 0.2s;
        }

        .detail-button:hover {
            background: #e89400;
            transform: translateY(-1px);
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #929cad;
        }

        .footer-note {
            text-align: center;
            color: #9aa4b4;
            font-size: 12px;
            margin-top: 25px;
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
                padding: 25px 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 17px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .menu-title {
                margin-top: 15px;
            }

            .nav-menu {
                flex-direction: row;
            }

            .nav-menu a {
                flex: 1;
                text-align: center;
                padding: 11px 5px;
                font-size: 12px;
            }

            .sidebar-bottom {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                margin-top: 15px;
                padding-top: 13px;
            }

            .user-info {
                padding: 0;
            }

            .logout {
                width: auto;
                padding: 10px 14px;
            }

            .main-content {
                margin-left: 0;
                padding: 22px 15px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .welcome-card {
                padding: 22px;
            }

            .table-card {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <h2>Onyx's Laundry</h2>
        <p>Sistem Manajemen Laundry</p>
    </div>

    <div class="menu-title">MENU PETUGAS</div>

    <nav class="nav-menu">
        <a href="index.php?page=staff-orders" class="active">
            Daftar Pesanan
        </a>
    </nav>

    <div class="sidebar-bottom">

        <div class="user-info">
            <strong>Petugas</strong>
            Akses pengelolaan pesanan
        </div>

        <form action="index.php?page=logout" method="POST">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= staffEscape($_SESSION['csrf_token'] ?? '') ?>"
            >

            <button type="submit" class="logout">
                Keluar
            </button>
        </form>

    </div>

</aside>

<main class="main-content">

    <div class="top-header">
        <div>
            <h1>Dashboard Petugas</h1>
            <p>Selamat datang di halaman pengelolaan pesanan laundry.</p>
        </div>

        <span class="role-badge">AREA PETUGAS</span>
    </div>

    <section class="welcome-card">
        <h2>Kelola Pengerjaan Laundry</h2>
        <p>
            Pantau pesanan pelanggan dan perbarui status pengerjaan
            sesuai tahapan laundry yang sedang berlangsung.
        </p>
    </section>

    <section class="stats-grid">

        <div class="stat-card">
            <small>Total Pesanan</small>
            <strong><?= $totalPesanan ?></strong>
            <span class="description">Pesanan yang tersedia</span>
        </div>

        <div class="stat-card">
            <small>Menunggu Pengerjaan</small>
            <strong><?= $menunggu ?></strong>
            <span class="description">Pesanan belum diproses</span>
        </div>

        <div class="stat-card">
            <small>Dalam dan Selesai Diproses</small>
            <strong><?= $dikerjakan + $selesai ?></strong>
            <span class="description">Pesanan sudah masuk tahapan pengerjaan</span>
        </div>

    </section>

    <section class="table-card">

        <div class="table-header">
            <h2>Daftar Pesanan</h2>
            <span><?= $totalPesanan ?> pesanan ditemukan</span>
        </div>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Pesan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($orders)): ?>

                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada pesanan yang tersedia.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($orders as $index => $order): ?>

                            <?php
                            $status = $order['status'] ?? '';
                            $class = $statusClass[$status] ?? 'waiting';
                            ?>

                            <tr>

                                <td><?= $index + 1 ?></td>

                                <td>
                                    <strong>
                                        <?= staffEscape($order['kode_pesanan']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= staffEscape($order['nama_pelanggan']) ?>
                                </td>

                                <td>
                                    <?= staffEscape($order['tanggal_pesan']) ?>
                                </td>

                                <td>
                                    <span class="status <?= $class ?>">
                                        <?= staffEscape($status) ?>
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="index.php?page=staff-order-detail&id=<?= urlencode((string) $order['id_pesanan']) ?>"
                                        class="detail-button"
                                    >
                                        Kelola
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </section>

    <div class="footer-note">
        Onyx's Laundry &copy; <?= date('Y') ?>
    </div>

</main>

</body>
</html>
