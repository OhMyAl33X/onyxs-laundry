
<?php

/**
 * Variabel dari OrderStatusController.
 *
 * @var array $order
 * @var array $history
 * @var string|null $nextStatus
 */

$user = Auth::user();

function statusEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$statusClass = [
    'Menunggu' => 'waiting',
    'Dicuci' => 'process',
    'Dikeringkan' => 'process',
    'Disetrika' => 'process',
    'Siap Diambil' => 'ready',
    'Diambil' => 'completed'
];

$currentStatus = $order['status'] ?? 'Menunggu';
$currentClass = $statusClass[$currentStatus] ?? 'waiting';

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pesanan - Onyx's Laundry</title>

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

        .nav-menu a {
            display: block;
            padding: 13px 14px;
            color: #fca311;
            background: #263957;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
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
            flex-wrap: wrap;
            margin-bottom: 25px;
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

        .back-link {
            display: inline-block;
            padding: 10px 15px;
            background: white;
            color: #14213d;
            border: 1px solid #e1e6ee;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .back-link:hover {
            background: #edf1f7;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
        }

        .alert-error {
            background: #f8d7da;
            color: #842029;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            margin-bottom: 22px;
            box-shadow: 0 3px 14px rgba(0,0,0,0.04);
            border: 1px solid #edf0f5;
        }

        .card-header {
            margin-bottom: 22px;
        }

        .card-header h2 {
            color: #14213d;
            font-size: 18px;
            margin: 0 0 7px;
        }

        .card-header p {
            margin: 0;
            color: #8994a6;
            font-size: 13px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .info-item {
            padding-bottom: 13px;
            border-bottom: 1px solid #edf0f5;
        }

        .info-item small {
            color: #8994a6;
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
        }

        .info-item strong {
            color: #14213d;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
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

        .history-item {
            position: relative;
            padding: 0 0 22px 25px;
            border-left: 2px solid #e4e9f1;
            margin-left: 7px;
        }

        .history-item:last-child {
            padding-bottom: 0;
            border-left-color: transparent;
        }

        .history-item::before {
            content: "";
            position: absolute;
            left: -7px;
            top: 2px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #fca311;
            border: 2px solid white;
            box-shadow: 0 0 0 1px #fca311;
        }

        .history-item strong {
            color: #14213d;
            font-size: 14px;
        }

        .history-item small {
            display: block;
            color: #8994a6;
            font-size: 12px;
            margin-top: 6px;
        }

        .history-item p {
            color: #68758a;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 0;
        }

        .empty-history {
            color: #8994a6;
            font-size: 13px;
            padding: 10px 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            color: #14213d;
            font-size: 13px;
        }

        .next-status {
            background: #fff8e9;
            border: 1px solid #f8e1b1;
            padding: 15px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #75520e;
        }

        .form-group textarea {
            width: 100%;
            min-height: 105px;
            padding: 13px;
            border: 1px solid #d5dbe5;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            resize: vertical;
            outline: none;
            transition: 0.2s;
        }

        .form-group textarea:focus {
            border-color: #fca311;
            box-shadow: 0 0 0 3px rgba(252,163,17,0.12);
        }

        .submit-button {
            background: #fca311;
            color: #14213d;
            border: none;
            padding: 13px 20px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .submit-button:hover {
            background: #e89400;
            transform: translateY(-1px);
        }

        .finished {
            background: #e9f5ed;
            color: #247747;
            padding: 17px;
            border-radius: 9px;
            font-size: 14px;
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

            .info-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .card {
                padding: 19px;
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
    <a href="index.php?page=staff-orders">
        Dashboard
    </a>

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
                value="<?= statusEscape($_SESSION['csrf_token'] ?? '') ?>"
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
            <h1>Detail Pesanan</h1>
            <p>Informasi dan perkembangan pengerjaan laundry.</p>
        </div>

        <a href="index.php?page=staff-orders" class="back-link">
            Kembali ke Daftar
        </a>
    </div>

    <?php if (!empty($_SESSION['flash_success'])): ?>

        <div class="alert alert-success">
            <?= statusEscape($_SESSION['flash_success']) ?>
        </div>

        <?php unset($_SESSION['flash_success']); ?>

    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_error'])): ?>

        <div class="alert alert-error">
            <?= statusEscape($_SESSION['flash_error']) ?>
        </div>

        <?php unset($_SESSION['flash_error']); ?>

    <?php endif; ?>

    <section class="card">

        <div class="card-header">
            <h2>Informasi Pesanan</h2>
            <p>Detail data pesanan pelanggan.</p>
        </div>

        <div class="info-grid">

            <div class="info-item">
                <small>Kode Pesanan</small>
                <strong><?= statusEscape($order['kode_pesanan']) ?></strong>
            </div>

            <div class="info-item">
                <small>Nama Pelanggan</small>
                <strong><?= statusEscape($order['nama_pelanggan']) ?></strong>
            </div>

            <div class="info-item">
                <small>Nomor Kontak</small>
                <strong><?= statusEscape($order['no_kontak']) ?></strong>
            </div>

            <div class="info-item">
                <small>Tanggal Pesan</small>
                <strong><?= statusEscape($order['tanggal_pesan']) ?></strong>
            </div>

            <div class="info-item">
                <small>Total Biaya</small>
                <strong>
                    Rp <?= number_format((float) $order['total_biaya'], 0, ',', '.') ?>
                </strong>
            </div>

            <div class="info-item">
                <small>Status Pembayaran</small>
                <strong><?= statusEscape($order['status_bayar']) ?></strong>
            </div>

            <div class="info-item">
                <small>Status Pengerjaan</small>
                <span class="status <?= $currentClass ?>">
                    <?= statusEscape($currentStatus) ?>
                </span>
            </div>

        </div>

    </section>

    <section class="card">

        <div class="card-header">
            <h2>Riwayat Pengerjaan</h2>
            <p>Catatan perkembangan status pesanan.</p>
        </div>

        <?php if (empty($history)): ?>

            <div class="empty-history">
                Belum ada riwayat perubahan status.
            </div>

        <?php else: ?>

            <?php foreach ($history as $item): ?>

                <div class="history-item">

                    <strong>
                        <?= statusEscape($item['status']) ?>
                    </strong>

                    <small>
                        <?= statusEscape($item['waktu_ubah']) ?>
                    </small>

                    <?php if (!empty($item['catatan'])): ?>

                        <p>
                            <?= nl2br(statusEscape($item['catatan'])) ?>
                        </p>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

    <section class="card">

        <div class="card-header">
            <h2>Perbarui Status Pesanan</h2>
            <p>Perbarui tahapan pengerjaan sesuai kondisi pesanan.</p>
        </div>

        <?php if ($nextStatus !== null): ?>

            <div class="next-status">
                Status berikutnya:
                <strong><?= statusEscape($nextStatus) ?></strong>
            </div>

            <form
                action="index.php?page=staff-order-update"
                method="POST"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= statusEscape($_SESSION['csrf_token'] ?? '') ?>"
                >

                <input
                    type="hidden"
                    name="id_pesanan"
                    value="<?= statusEscape($order['id_pesanan']) ?>"
                >

                <input
                    type="hidden"
                    name="status"
                    value="<?= statusEscape($nextStatus) ?>"
                >

                <div class="form-group">

                    <label for="catatan">
                        Catatan Pengerjaan
                    </label>

                    <textarea
                        name="catatan"
                        id="catatan"
                        placeholder="Masukkan catatan pengerjaan jika diperlukan..."
                    ></textarea>

                </div>

                <button type="submit" class="submit-button">
                    Perbarui Status Pesanan
                </button>

            </form>

        <?php else: ?>

            <div class="finished">
                Pesanan sudah menyelesaikan seluruh tahapan pengerjaan.
            </div>

        <?php endif; ?>

    </section>

    <div class="footer-note">
        Onyx's Laundry &copy; <?= date('Y') ?>
    </div>

</main>

</body>
</html>
