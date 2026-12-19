<?php

// Nilai awal untuk menghindari undefined variable
$summary = $summary ?? [
    'total_pesanan' => 0,
    'total_tagihan' => 0,
    'total_pembayaran' => 0
];

$transactions = $transactions ?? [];
$tanggalMulai = $tanggalMulai ?? null;
$tanggalSelesai = $tanggalSelesai ?? null;

function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi - Onyx's Laundry</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background: #f4f6fb;
            min-height: 100vh;
        }

        .header {
            background: #101d3a;
            color: white;
            padding: 22px 0;
        }

        .header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .main {
            padding-top: 35px;
            padding-bottom: 50px;
        }

        .page-title {
            color: #101d3a;
            margin-bottom: 20px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .summary-card,
        .filter-card,
        .table-card {
            background: white;
            border-radius: 13px;
            padding: 22px;
            border: 1px solid #e8ebf2;
        }

        .summary-card p {
            color: #778198;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .summary-card h2 {
            color: #101d3a;
            font-size: 22px;
        }

        .filter-card {
            margin-bottom: 25px;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            gap: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .form-group label {
            color: #101d3a;
            font-size: 13px;
            font-weight: bold;
        }

        input[type="date"] {
            padding: 10px;
            border: 1px solid #dce1eb;
            border-radius: 7px;
        }

        .btn {
            padding: 11px 17px;
            border: none;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #101d3a;
            color: white;
        }

        .btn-secondary {
            background: #e9edf5;
            color: #101d3a;
        }

        .table-card {
            overflow-x: auto;
        }

        .table-card h3 {
            color: #101d3a;
            margin-bottom: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        th {
            background: #f4f6fb;
            color: #101d3a;
        }

        td {
            color: #505b70;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #eef1f6;
            color: #34415a;
            font-size: 11px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #778198;
        }

        .back-link {
            color: #f5c542;
            text-decoration: none;
            font-weight: bold;
        }

        @media(max-width: 700px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div class="container">
        <strong>ONYX'S LAUNDRY</strong>
        <a href="index.php?page=dashboard-pemilik" class="back-link">
            Kembali ke Dashboard
        </a>
    </div>
</header>

<main class="container main">

    <h1 class="page-title">Laporan Transaksi</h1>

    <!-- Ringkasan -->
    <section class="summary-grid">

        <article class="summary-card">
            <p>Total Pesanan</p>
            <h2>
                <?= number_format((int) $summary['total_pesanan'], 0, ',', '.') ?>
            </h2>
        </article>

        <article class="summary-card">
            <p>Total Tagihan</p>
            <h2>
                <?= formatRupiah($summary['total_tagihan']) ?>
            </h2>
        </article>

        <article class="summary-card">
            <p>Total Pembayaran Diterima</p>
            <h2>
                <?= formatRupiah($summary['total_pembayaran']) ?>
            </h2>
        </article>

    </section>

    <!-- Filter Tanggal -->
    <section class="filter-card">

        <h3>Filter Periode Transaksi</h3>

        <form action="index.php" method="GET" class="filter-form">

            <input type="hidden" name="page" value="owner-reports">

            <div class="form-group">
                <label for="tanggal_mulai">Dari Tanggal</label>
                <input
                    type="date"
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    value="<?= htmlspecialchars($tanggalMulai ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="form-group">
                <label for="tanggal_selesai">Sampai Tanggal</label>
                <input
                    type="date"
                    id="tanggal_selesai"
                    name="tanggal_selesai"
                    value="<?= htmlspecialchars($tanggalSelesai ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Tampilkan
            </button>

            <a href="index.php?page=owner-reports" class="btn btn-secondary">
                Reset
            </a>

        </form>

    </section>

    <!-- Tabel Transaksi -->
    <section class="table-card">

        <h3>Riwayat Transaksi</h3>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total Tagihan</th>
                    <th>Dibayar</th>
                    <th>Status Pesanan</th>
                    <th>Status Pembayaran</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($transactions)): ?>

                    <tr>
                        <td colspan="8" class="empty">
                            Belum ada transaksi pada periode ini.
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
                                <?= formatRupiah($transaction['total_biaya']) ?>
                            </td>

                            <td>
                                <?= formatRupiah($transaction['total_dibayar']) ?>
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

    </section>

</main>

</body>
</html>
