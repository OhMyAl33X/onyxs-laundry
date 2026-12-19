
<?php

/**
 * Variabel dari CustomerServiceController.
 *
 * @var array $services
 */

$user = Auth::user();

function customerServiceEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Laundry - Onyx's Laundry</title>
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
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .header h1 {
            margin: 0;
            color: #172b4d;
        }

        .back-link {
            display: inline-block;
            padding: 10px 18px;
            background: #172b4d;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
        }

        .service-card {
            background: white;
            padding: 24px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-top: 4px solid #f5c542;
        }

        .service-card h3 {
            margin-top: 0;
            color: #172b4d;
        }

        .price {
            font-size: 22px;
            font-weight: bold;
            color: #172b4d;
            margin: 15px 0;
        }

        .service-info {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        .order-button {
            display: block;
            margin-top: 20px;
            padding: 12px;
            background: #172b4d;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: .2s;
        }

        .order-button:hover {
            background: #f5c542;
            color: #172b4d;
        }

        .main-order-button {
            display: inline-block;
            margin-top: 25px;
            padding: 13px 22px;
            background: #f5c542;
            color: #172b4d;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .empty {
            background: white;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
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
            <h1>Layanan Laundry</h1>
            <p>Daftar layanan yang tersedia di Onyx's Laundry.</p>
        </div>

        <a href="index.php?page=dashboard-pelanggan" class="back-link">
            Kembali ke Dashboard
        </a>
    </div>

    <?php if (empty($services)): ?>

        <div class="empty">
            <h3>Belum Ada Layanan</h3>
            <p>Saat ini belum tersedia layanan laundry aktif.</p>
        </div>

    <?php else: ?>

        <div class="service-grid">

            <?php foreach ($services as $service): ?>

                <div class="service-card">

                    <h3>
                        <?= customerServiceEscape($service['nama']); ?>
                    </h3>

                    <div class="price">
                        Rp <?= number_format((float) $service['harga'], 0, ',', '.'); ?>
                    </div>

                    <div class="service-info">
                        <p>
                            Durasi standar:
                            <?= customerServiceEscape($service['durasi_standar']); ?>
                            hari
                        </p>

                        <p>
                            Satuan:
                            <?= customerServiceEscape($service['satuan']); ?>
                        </p>
                    </div>

                    <a href="index.php?page=customer-order-create"
                       class="order-button">
                        Pesan Sekarang
                    </a>

                </div>

            <?php endforeach; ?>

        </div>

        <div style="text-align: center;">
            <a href="index.php?page=customer-order-create"
               class="main-order-button">
                + Buat Pesanan Laundry
            </a>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
