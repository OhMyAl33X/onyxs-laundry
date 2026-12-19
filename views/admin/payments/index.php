
<?php

$orders = $orders ?? [];

function paymentIndexEscape(mixed $value): string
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
    <title>Manajemen Pembayaran - Onyx's Laundry</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background: #f4f6fb;
            margin: 0;
            font-family: Arial, sans-serif;
            color: #263248;
        }

        .payment-container {
            max-width: 1150px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .payment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .payment-header h1 {
            color: #172b4d;
            margin: 0 0 8px;
        }

        .payment-header p {
            color: #718096;
            margin: 0;
        }

        .payment-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
            overflow-x: auto;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
            background: #f4c542;
            color: #172b4d;
        }

        .btn:hover {
            background: #e8b92d;
        }

        .btn-back {
            background: #172b4d;
            color: white;
        }

        .btn-search {
            background: #172b4d;
            color: white;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #edf0f5;
            text-align: left;
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
        }

        td {
            font-size: 14px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-lunas {
            background: #dcfce7;
            color: #166534;
        }

        .status-sebagian {
            background: #fef3c7;
            color: #92400e;
        }

        .status-belum {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #718096;
        }
    </style>
</head>

<body>

<div class="payment-container">

    <div class="payment-header">
        <div>
            <h1>Manajemen Pembayaran</h1>
            <p>Kelola pembayaran DP dan pelunasan pesanan pelanggan.</p>
        </div>

        <a href="index.php?page=dashboard-admin" class="btn btn-back">
            Kembali ke Dashboard
        </a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= paymentIndexEscape($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <?= paymentIndexEscape($error) ?>
        </div>
    <?php endif; ?>

    <div class="payment-card">

        <h3>Daftar Pesanan</h3>

        <p style="color:#718096; margin-bottom:20px;">
            Pilih pesanan untuk melihat rincian dan mencatat pembayaran.
        </p>

        <form action="index.php" method="GET" style="margin-bottom:20px;">
            <input type="hidden" name="page" value="admin-payment-search">

            <button type="submit" class="btn btn-search">
                Cari Pesanan Berdasarkan Kode
            </button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Total Tagihan</th>
                    <th>Sudah Dibayar</th>
                    <th>Sisa Tagihan</th>
                    <th>Status Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($orders)): ?>

                    <tr>
                        <td colspan="8" class="empty">
                            Belum ada pesanan.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($orders as $index => $order): ?>

                        <?php
                        $total = (float) $order['total_biaya'];
                        $dibayar = (float) $order['total_dibayar'];
                        $sisa = max(0, $total - $dibayar);

                        $status = $order['status_bayar'];

                        $statusClass = 'status-belum';

                        if ($status === 'Lunas') {
                            $statusClass = 'status-lunas';
                        } elseif ($status === 'Dibayar Sebagian') {
                            $statusClass = 'status-sebagian';
                        }
                        ?>

                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <strong>
                                    <?= paymentIndexEscape($order['kode_pesanan']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= paymentIndexEscape($order['nama_pelanggan']) ?>
                            </td>

                            <td>
                                Rp <?= number_format($total, 0, ',', '.') ?>
                            </td>

                            <td>
                                Rp <?= number_format($dibayar, 0, ',', '.') ?>
                            </td>

                            <td>
                                Rp <?= number_format($sisa, 0, ',', '.') ?>
                            </td>

                            <td>
                                <span class="status <?= $statusClass ?>">
                                    <?= paymentIndexEscape($status) ?>
                                </span>
                            </td>

                            <td>
                                <a
                                    href="index.php?page=admin-payment-search&kode_pesanan=<?= urlencode($order['kode_pesanan']) ?>"
                                    class="btn"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
