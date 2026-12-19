
<?php
/** @var array $customer */
$error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pelanggan - Onyx's Laundry</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .detail-page {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 24px;
            color: #14213d;
        }

        .detail-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 30px;
        }

        .detail-card h1 {
            margin-top: 0;
            margin-bottom: 8px;
        }

        .detail-description {
            color: #718096;
            margin-bottom: 30px;
        }

        .detail-item {
            padding: 17px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            display: block;
            color: #718096;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .detail-value {
            font-size: 16px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .detail-actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .detail-btn {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 8px;
            background: #f5c542;
            color: #14213d;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .detail-btn-secondary {
            background: #e9edf5;
        }

        .detail-back {
            display: inline-block;
            margin-bottom: 20px;
            color: #14213d;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="detail-page">

    <a href="index.php?page=admin-customers" class="detail-back">
        &larr; Kembali ke Data Pelanggan
    </a>

    <div class="detail-card">

        <h1>Detail Pelanggan</h1>

        <p class="detail-description">
            Informasi lengkap pelanggan Onyx's Laundry.
        </p>

        <div class="detail-item">
            <span class="detail-label">ID Pelanggan</span>
            <div class="detail-value">
                <?= e($customer['id_pengguna']) ?>
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Nama Lengkap</span>
            <div class="detail-value">
                <?= e($customer['nama']) ?>
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Username</span>
            <div class="detail-value">
                <?= e($customer['username']) ?>
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Nomor Kontak</span>
            <div class="detail-value">
                <?= e($customer['no_kontak']) ?>
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Alamat</span>
            <div class="detail-value">
                <?= nl2br(e($customer['alamat'] ?? '-')) ?>
            </div>
        </div>

        <div class="detail-item">
            <span class="detail-label">Peran Akun</span>
            <div class="detail-value">
                Pelanggan
            </div>
        </div>

        <div class="detail-actions">

            <a href="index.php?page=admin-customers-edit&id=<?= urlencode($customer['id_pengguna']) ?>"
               class="detail-btn">
                Edit Pelanggan
            </a>

            <a href="index.php?page=admin-customers"
               class="detail-btn detail-btn-secondary">
                Kembali
            </a>

        </div>

    </div>

</div>

</body>
</html>
