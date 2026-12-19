
<?php

$user = Auth::user();

function customerOrdersEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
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
        body {
            background: #f4f6fb;
            margin: 0;
            font-family: Arial, sans-serif;
            color: #17233c;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            color: #172b4d;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-primary {
            background: #172b4d;
            color: white;
        }

        .table-wrapper {
            background: white;
            border-radius: 14px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e5eaf2;
        }

        th {
            color: #172b4d;
            background: #f8f9fc;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #fff3cd;
            color: #856404;
            font-size: 12px;
            font-weight: bold;
        }

        .status-payment {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #ffe5e5;
            color: #a12626;
            font-size: 12px;
            font-weight: bold;
        }

        .detail-link {
            color: #172b4d;
            font-weight: bold;
            text-decoration: none;
        }

        .empty {
            text-align: center;
            padding: 40px 20px;
            background: white;
            border-radius: 14px;
            color: #64748b;
        }

        @media (max-width: 600px) {
            .container {
                margin: 25px auto;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Pesanan Saya</h1>
            <p>Daftar seluruh pesanan laundry milikmu.</p>
        </div>

        <a href="index.php?page=customer-order-create"
           class="btn btn-primary">
            + Buat Pesanan
        </a>
    </div>

    <?php if (empty($orders)): ?>

        <div class="empty">
            <h3>Belum Ada Pesanan</h3>
            <p>Kamu belum memiliki pesanan laundry.</p>

            <a href="index.php?page=customer-services"
               class="btn btn-primary">
                Lihat Layanan
            </a>
        </div>

    <?php else: ?>

        <div class="table-wrapper">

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
                                    <?= customerOrdersEscape($order['kode_pesanan']) ?>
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
                                    <?= customerOrdersEscape($order['status']) ?>
                                </span>
                            </td>

                            <td>
                                <span class="status-payment">
                                    <?= customerOrdersEscape($order['status_bayar']) ?>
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

        </div>

    <?php endif; ?>

    <div style="margin-top: 25px;">
        <a href="index.php?page=dashboard-pelanggan">
            ← Kembali ke Dashboard
        </a>
    </div>

</div>

</body>
</html>
