
<?php

// Mengambil data dari Controller
$order = $order ?? [];
$details = $details ?? [];
$history = $history ?? [];

// Fungsi keamanan output HTML
function customerOrderDetailEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Warna berdasarkan status pesanan
$statusColors = [
    'Menunggu' => '#fff3cd',
    'Dicuci' => '#dbeafe',
    'Dikeringkan' => '#e0e7ff',
    'Disetrika' => '#fce7f3',
    'Siap Diambil' => '#dcfce7',
    'Diambil' => '#d1fae5'
];

$statusColor = $statusColors[$order['status']] ?? '#e5e7eb';

?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Onyx's Laundry</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background: #f4f6fb;
            margin: 0;
            font-family: Arial, sans-serif;
            color: #17233c;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .header, .card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        h1, h2 {
            color: #172b4d;
        }

        .order-code {
            color: #64748b;
            margin-top: -8px;
        }

        .status {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            background: <?= customerOrderDetailEscape($statusColor) ?>;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e5eaf2;
        }

        th {
            background: #f8f9fc;
            color: #172b4d;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .total {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            color: #172b4d;
            margin-top: 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .info-label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .info-value {
            font-weight: bold;
        }

        .history-item {
            border-left: 3px solid #f4c542;
            padding: 5px 0 18px 18px;
            margin-left: 8px;
        }

        .history-status {
            font-weight: bold;
            color: #172b4d;
        }

        .history-date {
            color: #64748b;
            font-size: 13px;
            margin-top: 5px;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            background: #172b4d;
            color: white;
        }

        .empty-history {
            color: #64748b;
        }

        @media (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .container {
                margin: 25px auto;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Detail Pesanan</h1>

        <p class="order-code">
            Kode Pesanan:
            <strong>
                <?= customerOrderDetailEscape($order['kode_pesanan']) ?>
            </strong>
        </p>

        <p>
            Status saat ini:
            <span class="status">
                <?= customerOrderDetailEscape($order['status']) ?>
            </span>
        </p>
    </div>

    <div class="card">
        <h2>Informasi Pesanan</h2>

        <div class="info-grid">
            <div>
                <div class="info-label">Tanggal Pesan</div>
                <div class="info-value">
                    <?= customerOrderDetailEscape(date(
                        'd-m-Y H:i',
                        strtotime($order['tanggal_pesan'])
                    )) ?>
                </div>
            </div>

            <div>
                <div class="info-label">Estimasi Selesai</div>
                <div class="info-value">
                    <?= $order['estimasi_selesai']
                        ? customerOrderDetailEscape(date(
                            'd-m-Y H:i',
                            strtotime($order['estimasi_selesai'])
                        ))
                        : 'Belum ditentukan' ?>
                </div>
            </div>

            <div>
                <div class="info-label">Status Pembayaran</div>
                <div class="info-value">
                    <?= customerOrderDetailEscape($order['status_bayar']) ?>
                </div>
            </div>

            <div>
                <div class="info-label">Pelanggan</div>
                <div class="info-value">
                    <?= customerOrderDetailEscape($order['nama_pelanggan']) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Rincian Layanan</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($details as $detail): ?>
                        <tr>
                            <td>
                                <?= customerOrderDetailEscape($detail['nama_layanan']) ?>
                            </td>

                            <td>
                                <?= customerOrderDetailEscape($detail['jumlah']) ?>
                                <?= customerOrderDetailEscape($detail['satuan']) ?>
                            </td>

                            <td>
                                Rp<?= number_format(
                                    (float) $detail['harga_saat_pesan'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </td>

                            <td>
                                Rp<?= number_format(
                                    (float) $detail['subtotal'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="total">
            Total:
            Rp<?= number_format(
                (float) $order['total_biaya'],
                0,
                ',',
                '.'
            ) ?>
        </div>
    </div>

    <div class="card">
        <h2>Riwayat Status Pesanan</h2>

        <?php if (empty($history)): ?>

            <p class="empty-history">
                Belum ada riwayat perubahan status pesanan.
            </p>

        <?php else: ?>

            <?php foreach ($history as $item): ?>
                <div class="history-item">
                    <div class="history-status">
                        <?= customerOrderDetailEscape($item['status']) ?>
                    </div>

                    <div class="history-date">
                        <?= customerOrderDetailEscape(date(
                            'd-m-Y H:i',
                            strtotime($item['waktu_ubah'])
                        )) ?>
                    </div>

                    <?php if (!empty($item['catatan'])): ?>
                        <p>
                            <?= customerOrderDetailEscape($item['catatan']) ?>
                        </p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>
    </div>

    <a href="index.php?page=customer-orders" class="btn">
        ← Kembali ke Pesanan Saya
    </a>

</div>

</body>
</html>
