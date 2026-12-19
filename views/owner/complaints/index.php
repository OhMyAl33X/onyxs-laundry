
<?php

$complaints = $complaints ?? [];

function ownerComplaintEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$statusColors = [
    'Diajukan' => '#fff3cd',
    'Diproses' => '#cfe2ff',
    'Selesai' => '#d1fae5',
    'Ditolak' => '#fee2e2'
];

$currentPage = $_GET['page'] ?? '';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengaduan - Onyx's Laundry</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f6fb;
            font-family: Arial, sans-serif;
            color: #26334d;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 245px;
            height: 100vh;
            padding: 28px 18px;
            background: #101d3a;
            color: white;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .brand {
            padding: 0 12px 30px;
        }

        .brand h2 {
            margin: 0;
            font-size: 21px;
        }

        .brand p {
            margin: 7px 0 0;
            color: #aab5cc;
            font-size: 12px;
        }

        .menu-label {
            padding: 0 12px;
            margin-bottom: 12px;
            color: #8996b1;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .nav-menu a {
            padding: 13px 14px;
            border-radius: 9px;
            color: #c8d1e2;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: #263b62;
            color: white;
        }

        .nav-menu a.active {
            font-weight: bold;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #344361;
        }

        .logout-form button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #263b62;
            color: white;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .logout-form button:hover {
            background: #354d79;
        }

        /* Konten utama */
        .main-content {
            margin-left: 245px;
            padding: 38px;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            margin: 0 0 9px;
            color: #101d3a;
            font-size: 27px;
        }

        .page-header p {
            margin: 0;
            color: #778198;
            font-size: 14px;
        }

        .content-card {
            background: white;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 4px 18px rgba(16, 29, 58, 0.04);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-header h3 {
            margin: 0;
            color: #101d3a;
            font-size: 17px;
        }

        .total-label {
            color: #778198;
            font-size: 13px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px 13px;
            text-align: left;
            border-bottom: 1px solid #e8ebf2;
            vertical-align: middle;
            font-size: 13px;
        }

        th {
            background: #f8f9fc;
            color: #101d3a;
            font-weight: bold;
        }

        td {
            color: #566078;
            line-height: 1.6;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .empty {
            padding: 55px 20px;
            text-align: center;
            color: #778198;
        }

        .empty h3 {
            color: #101d3a;
            margin-bottom: 8px;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 18px;
            }

            .brand {
                padding-bottom: 18px;
            }

            .nav-menu {
                flex-direction: row;
                overflow-x: auto;
                padding-bottom: 5px;
            }

            .nav-menu a {
                flex-shrink: 0;
                padding: 11px;
                font-size: 12px;
            }

            .menu-label {
                margin-bottom: 8px;
            }

            .sidebar-bottom {
                margin-top: 15px;
                padding-top: 12px;
            }

            .logout-form button {
                padding: 10px;
            }

            .main-content {
                margin-left: 0;
                padding: 24px 16px;
            }

            .content-card {
                padding: 16px;
            }

            .page-header h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<aside class="sidebar">

    <div class="brand">
        <h2>Onyx's Laundry</h2>
        <p>Panel Pemilik</p>
    </div>

    <div class="menu-label">Menu Utama</div>

    <nav class="nav-menu">

        <a
            href="index.php?page=dashboard-pemilik"
            class="<?= $currentPage === 'dashboard-pemilik' ? 'active' : '' ?>"
        >
            Dashboard
        </a>

        <a
            href="index.php?page=owner-summary"
            class="<?= $currentPage === 'owner-summary' ? 'active' : '' ?>"
        >
            Ringkasan
        </a>

        <a
            href="index.php?page=owner-revenue"
            class="<?= $currentPage === 'owner-revenue' ? 'active' : '' ?>"
        >
            Pendapatan
        </a>

        <a
            href="index.php?page=owner-complaints"
            class="<?= $currentPage === 'owner-complaints' ? 'active' : '' ?>"
        >
            Pengaduan
        </a>

    </nav>

    <div class="sidebar-bottom">
        <form
            action="index.php?page=logout"
            method="POST"
            class="logout-form"
        >
            <input
                type="hidden"
                name="csrf_token"
                value="<?= ownerComplaintEscape($_SESSION['csrf_token'] ?? '') ?>"
            >

            <button type="submit">
                Keluar
            </button>
        </form>
    </div>

</aside>

<!-- Konten -->
<main class="main-content">

    <section class="page-header">
        <h1>Pengaduan Pelanggan</h1>
        <p>Pantau seluruh pengaduan dan status penanganan pelanggan.</p>
    </section>

    <section class="content-card">

        <div class="table-header">
            <h3>Daftar Pengaduan</h3>

            <span class="total-label">
                Total: <?= count($complaints) ?> pengaduan
            </span>
        </div>

        <?php if (empty($complaints)): ?>

            <div class="empty">
                <h3>Belum Ada Pengaduan</h3>
                <p>Belum ada pelanggan yang mengajukan pengaduan.</p>
            </div>

        <?php else: ?>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pelanggan</th>
                            <th>Kode Pesanan</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Isi Pengaduan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($complaints as $index => $complaint): ?>

                            <?php
                            $status = $complaint['status_penanganan'] ?? '';
                            $statusColor = $statusColors[$status] ?? '#e8ebf2';
                            ?>

                            <tr>

                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td>
                                    <?= ownerComplaintEscape(
                                        $complaint['nama_pelanggan'] ?? '-'
                                    ) ?>
                                </td>

                                <td>
                                    <?= ownerComplaintEscape(
                                        $complaint['kode_pesanan'] ?? '-'
                                    ) ?>
                                </td>

                                <td>
                                    <?= ownerComplaintEscape(
                                        $complaint['waktu_pengajuan'] ?? '-'
                                    ) ?>
                                </td>

                                <td>
                                    <?= nl2br(ownerComplaintEscape(
                                        $complaint['isi'] ?? '-'
                                    )) ?>
                                </td>

                                <td>
                                    <span
                                        class="status"
                                        style="background: <?= ownerComplaintEscape($statusColor) ?>;"
                                    >
                                        <?= ownerComplaintEscape($status) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>
                </table>

            </div>

        <?php endif; ?>

    </section>

</main>

</body>
</html>
