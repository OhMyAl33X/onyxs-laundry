
<?php

$order = $order ?? null;
$payments = $payments ?? [];

function paymentSearchEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;

unset($_SESSION['success'], $_SESSION['error']);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pencarian Pembayaran - Onyx's Laundry</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background: #f4f6fb;
            margin: 0;
            font-family: Arial, sans-serif;
            color: #263248;
        }

        .container {
            max-width: 950px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1, h2, h3 {
            color: #172b4d;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
            margin-bottom: 22px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        input {
            padding: 12px;
            border: 1px solid #dce2eb;
            border-radius: 7px;
            flex: 1;
            min-width: 200px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            background: #f4c542;
            color: #172b4d;
        }

        .btn-dark {
            background: #172b4d;
            color: white;
        }

        .btn:hover {
            opacity: .9;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .info-item {
            padding: 14px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .info-item small {
            display: block;
            color: #718096;
            margin-bottom: 7px;
        }

        .info-item strong {
            color: #172b4d;
        }

        .payment-form {
            display: grid;
            gap: 14px;
        }

        .payment-form label {
            font-weight: bold;
        }

        .payment-form input {
            width: 100%;
            box-sizing: border-box;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 450px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
        }

        th {
            background: #f8fafc;
            color: #475569;
        }

        .empty {
            text-align: center;
            color: #718096;
            padding: 25px;
        }

        @media (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Pencarian Pembayaran</h1>
            <p style="color:#718096;">
                Cari pesanan dan catat pembayaran pelanggan.
            </p>
        </div>

        <a href="index.php?page=admin-payments" class="btn btn-dark">
            Kembali
        </a>
    </div>

    <?php if ($success): ?>
        <div class="alert success">
            <?= paymentSearchEscape($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error">
            <?= paymentSearchEscape($error) ?>
        </div>
    <?php endif; ?>

    <div class="card">

        <h3>Cari Kode Pesanan</h3>

        <form action="index.php" method="GET" class="search-form">

            <input
                type="hidden"
                name="page"
                value="admin-payment-search"
            >

            <input
                type="text"
                name="kode_pesanan"
                placeholder="Masukkan kode pesanan"
                value="<?= paymentSearchEscape($_GET['kode_pesanan'] ?? '') ?>"
                required
            >

            <button type="submit" class="btn">
                Cari Pesanan
            </button>

        </form>

    </div>

    <?php if ($order): ?>

        <?php
        $total = (float) $order['total_biaya'];

        $dibayar = 0;

        foreach ($payments as $payment) {
            if ($payment['status'] === 'Berhasil') {
                $dibayar += (float) $payment['nominal'];
            }
        }

        $sisa = max(0, $total - $dibayar);
        ?>

        <div class="card">

            <h3>Informasi Pesanan</h3>

            <div class="info-grid">

                <div class="info-item">
                    <small>Kode Pesanan</small>
                    <strong>
                        <?= paymentSearchEscape($order['kode_pesanan']) ?>
                    </strong>
                </div>

                <div class="info-item">
                    <small>Nama Pelanggan</small>
                    <strong>
                        <?= paymentSearchEscape($order['nama_pelanggan']) ?>
                    </strong>
                </div>

                <div class="info-item">
                    <small>Total Tagihan</small>
                    <strong>
                        Rp <?= number_format($total, 0, ',', '.') ?>
                    </strong>
                </div>

                <div class="info-item">
                    <small>Total Dibayar</small>
                    <strong>
                        Rp <?= number_format($dibayar, 0, ',', '.') ?>
                    </strong>
                </div>

                <div class="info-item">
                    <small>Sisa Tagihan</small>
                    <strong>
                        Rp <?= number_format($sisa, 0, ',', '.') ?>
                    </strong>
                </div>

                <div class="info-item">
                    <small>Status Pembayaran</small>
                    <strong>
                        <?= paymentSearchEscape($order['status_bayar']) ?>
                    </strong>
                </div>

            </div>

        </div>

        <?php if ($sisa > 0): ?>

            <div class="card">

                <h3>Catat Pembayaran</h3>

                <form
                    action="index.php?page=admin-payment-store"
                    method="POST"
                    class="payment-form"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= paymentSearchEscape($_SESSION['csrf_token'] ?? '') ?>"
                    >

                    <input
                        type="hidden"
                        name="id_pesanan"
                        value="<?= paymentSearchEscape($order['id_pesanan']) ?>"
                    >

                    <div>
                        <label for="nominal">Nominal Pembayaran (Rp)</label>

                        <input
                            type="number"
                            id="nominal"
                            name="nominal"
                            min="1"
                            max="<?= (int) $sisa ?>"
                            step="1"
                            placeholder="Masukkan nominal pembayaran"
                            required
                        >

                        <small style="color:#718096;">
                            Maksimal pembayaran:
                            Rp <?= number_format($sisa, 0, ',', '.') ?>
                        </small>
                    </div>

                    <button type="submit" class="btn">
                        Simpan Pembayaran
                    </button>

                </form>

            </div>

        <?php else: ?>

            <div class="card">
                <div class="alert success">
                    Pesanan ini sudah lunas. Tidak ada tagihan tersisa.
                </div>
            </div>

        <?php endif; ?>

        <div class="card">

            <h3>Riwayat Pembayaran</h3>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>ID Pembayaran</th>
                            <th>Nominal</th>
                            <th>Waktu Pembayaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($payments)): ?>

                            <tr>
                                <td colspan="5" class="empty">
                                    Belum ada pembayaran.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($payments as $index => $payment): ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <?= paymentSearchEscape($payment['id_pembayaran']) ?>
                                    </td>

                                    <td>
                                        Rp <?= number_format(
                                            (float) $payment['nominal'],
                                            0,
                                            ',',
                                            '.'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= paymentSearchEscape($payment['waktu_bayar']) ?>
                                    </td>

                                    <td>
                                        <?= paymentSearchEscape($payment['status']) ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>
                </table>

            </div>

        </div>

    <?php endif; ?>

</div>

</body>
</html>
