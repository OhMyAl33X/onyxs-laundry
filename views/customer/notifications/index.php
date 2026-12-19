
<?php

$notifications = $notifications ?? [];

function escapeNotification(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - Onyx's Laundry</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background: #f4f6fb;
            min-height: 100vh;
        }

        .notification-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-header h1 {
            color: #172554;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #64748b;
        }

        .back-link {
            text-decoration: none;
            color: #1e40af;
            font-weight: 600;
        }

        .notification-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 15px;
            border-left: 5px solid #facc15;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        }

        .notification-card h3 {
            color: #172554;
            margin-bottom: 10px;
        }

        .notification-card p {
            color: #475569;
            margin-bottom: 10px;
        }

        .notification-meta {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .detail-link {
            display: inline-block;
            color: #1d4ed8;
            text-decoration: none;
            font-weight: 600;
        }

        .empty-state {
            background: white;
            padding: 35px;
            text-align: center;
            border-radius: 12px;
            color: #64748b;
        }

        @media (max-width: 600px) {
            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="notification-container">

    <div class="page-header">
        <div>
            <h1>Notifikasi Saya</h1>
            <p>Informasi terbaru mengenai pesanan laundry kamu.</p>
        </div>

        <a href="index.php?page=dashboard-pelanggan" class="back-link">
            Kembali ke Dashboard
        </a>
    </div>

    <?php if (empty($notifications)): ?>

        <div class="empty-state">
            <h3>Belum Ada Notifikasi</h3>
            <p>Notifikasi pesanan akan muncul di halaman ini.</p>
        </div>

    <?php else: ?>

        <?php foreach ($notifications as $notification): ?>

            <div class="notification-card">

                <h3>Pesanan Siap Diambil</h3>

                <p>
                    <?= escapeNotification($notification['isi']) ?>
                </p>

                <div class="notification-meta">
                    Kode Pesanan:
                    <strong>
                        <?= escapeNotification($notification['kode_pesanan']) ?>
                    </strong>
                    <br>

                    Waktu:
                    <?php if (!empty($notification['waktu_notifikasi'])): ?>
                        <?= escapeNotification(
                            date(
                                'd-m-Y H:i',
                                strtotime($notification['waktu_notifikasi'])
                            )
                        ) ?>
                    <?php else: ?>
                        Belum tersedia
                    <?php endif; ?>
                </div>

                <a
                    href="index.php?page=customer-order-detail&id=<?= urlencode($notification['id_pesanan']) ?>"
                    class="detail-link"
                >
                    Lihat Detail Pesanan
                </a>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

</body>
</html>
