
<?php

$transactions = $transactions ?? [];
$tanggalMulai = $tanggalMulai ?? null;
$tanggalSelesai = $tanggalSelesai ?? null;

function formatHistoryRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Transaksi - Onyx's Laundry</title>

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
            color: #f5c542;
            font-size: 19px;
            margin: 0 0 7px;
        }

        .sidebar-brand p {
            color: #aeb8cb;
            font-size: 12px;
            margin: 0;
        }

        .sidebar-menu {
            margin-top: 28px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 8px;
            color: #c4ccda;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar-menu a:hover {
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

        .logout-button {
            width: 100%;
            padding: 12px;
            background: rgba(255,255,255,0.08);
            color: white;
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

        /* Main */
        .owner-main {
            min-height: 100vh;
            margin-left: 245px;
            padding: 32px;
        }

        .top-header {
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

        /* Filter */
        .filter-box,
        .table-box {
            background: white;
            padding: 25px;
            border-radius: 13px;
            border: 1px solid #e8ebf2;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(16,29,58,0.03);
        }

        .section-title {
            color: #101d3a;
            font-size: 16px;
            margin: 0 0 20px;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            gap: 15px;
        }

        .form-group {
            flex: 1;
            min-width: 180px;
        }

        .form-group label {
            display: block;
            color: #34415b;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce1eb;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #263e6b;
            box-shadow: 0 0 0 3px rgba(38,62,107,0.08);
        }

        .btn-filter,
        .btn-reset {
            padding: 12px 20px;
            border-radius: 7px;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-filter {
            background: #101d3a;
            color: white;
            border: none;
        }

        .btn-filter:hover {
            background: #263e6b;
        }

        .btn-reset {
            background: #e8ebf2;
            color: #101d3a;
        }

        .btn-reset:hover {
            background: #dce1eb;
        }

        /* Table */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        th,
        td {
            padding: 14px 12px;
            border-bottom: 1px solid #e8ebf2;
            text-align: left;
            font-size: 13px;
            white-space: nowrap;
        }

        th {
            color: #101d3a;
            background: #f8f9fc;
            font-weight: bold;
        }

        td {
            color: #4c566c;
        }

        tbody tr:hover {
            background: #fafbfe;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            background: #edf0f5;
            color: #475467;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #8490a5;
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

            .sidebar-menu {
                display: flex;
                overflow-x: auto;
                gap: 7px;
                margin-top: 15px;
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

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            .form-group {
                width: 100%;
            }

            .btn-filter,
            .btn-reset {
                text-align: center;
            }

            .filter-box,
            .table-box {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<aside class="owner-sidebar">

    <div class="sidebar-brand">
        <h2>ONYX'S LAUNDRY</h2>
        <p>Management System</p>
    </div>

    <nav class="sidebar-menu">

        <a href="index.php?page=dashboard-pemilik">
            <span class="menu-icon">⌂</span>
            Dashboard
        </a>

        <a href="index.php?page=owner-summary">
            <span class="menu-icon">▦</span>
            Ringkasan
        </a>

        <a href="index.php?page=owner-revenue">
            <span class="menu-icon">↗</span>
            Pendapatan
        </a>

        <a href="index.php?page=owner-complaints">
            <span class="menu-icon">✉</span>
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

<!-- Main Content -->
<main class="owner-main">

    <header class="top-header">
        <h1>Riwayat Transaksi</h1>
        <p>Daftar seluruh transaksi pesanan laundry yang tercatat dalam sistem.</p>
    </header>

    <!-- Filter Tanggal -->
    <section class="filter-box">

        <h3 class="section-title">Filter Riwayat Transaksi</h3>

        <form action="index.php" method="GET" class="filter-form">

            <input type="hidden" name="page" value="owner-history">

            <div class="form-group">
                <label for="tanggal_mulai">Tanggal Mulai</label>
                <input
                    type="date"
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    value="<?= htmlspecialchars($tanggalMulai ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="form-group">
                <label for="tanggal_selesai">Tanggal Selesai</label>
                <input
                    type="date"
                    id="tanggal_selesai"
                    name="tanggal_selesai"
                    value="<?= htmlspecialchars($tanggalSelesai ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <button type="submit" class="btn-filter">
                Tampilkan
            </button>

            <a href="index.php?page=owner-history" class="btn-reset">
                Reset
            </a>

        </form>

    </section>

    <!-- Tabel Transaksi -->
    <section class="table-box">

        <h3 class="section-title">Data Transaksi</h3>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Pesan</th>
                        <th>Total Tagihan</th>
                        <th>Total Dibayar</th>
                        <th>Status Pesanan</th>
                        <th>Status Pembayaran</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($transactions)): ?>

                        <tr>
                            <td colspan="8" class="empty">
                                Belum ada riwayat transaksi.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($transactions as $index => $transaction): ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <?= htmlspecialchars($transaction['kode_pesanan'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($transaction['nama_pelanggan'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= date('d-m-Y H:i', strtotime($transaction['tanggal_pesan'])) ?>
                                </td>

                                <td>
                                    <?= formatHistoryRupiah((float) $transaction['total_biaya']) ?>
                                </td>

                                <td>
                                    <?= formatHistoryRupiah((float) $transaction['total_dibayar']) ?>
                                </td>

                                <td>
                                    <span class="status">
                                        <?= htmlspecialchars($transaction['status'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="status">
                                        <?= htmlspecialchars($transaction['status_bayar'], ENT_QUOTES, 'UTF-8') ?>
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

</body>
</html>
