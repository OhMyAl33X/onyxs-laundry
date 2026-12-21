
<?php
$complaints = $complaints ?? [];

$currentPage = $_GET['page'] ?? 'admin-complaints';

function adminComplaintEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$statusColors = [
    'Diajukan' => '#fff3cd',
    'Diproses' => '#cfe2ff',
    'Selesai' => '#d1fae5',
    'Ditolak' => '#fee2e2'
];

$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';

unset($_SESSION['success'], $_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Komplain - Onyx's Laundry</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        :root {
            --sidebar-large: 250px;
            --sidebar-small: 76px;
            --navy: #101d3a;
            --yellow: #f5c542;
            --page-bg: #f4f6fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--page-bg);
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            color: #263248;
        }

        /* SIDEBAR ADMIN */

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-large);
            height: 100vh;
            background: var(--navy);
            color: white;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: width 0.25s ease;
            overflow: hidden;
        }

        body.sidebar-collapsed .admin-sidebar {
            width: var(--sidebar-small);
        }

        .admin-sidebar-header {
            height: 85px;
            padding: 0 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            white-space: nowrap;
        }

        .admin-logo {
            min-width: 38px;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--yellow);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: bold;
        }

        .admin-brand {
            font-size: 16px;
            font-weight: bold;
            line-height: 1.4;
            white-space: nowrap;
        }

        .admin-brand small {
            display: block;
            font-size: 11px;
            font-weight: normal;
            color: #b9c3d7;
        }

        body.sidebar-collapsed .admin-sidebar-header {
            padding: 0;
            justify-content: center;
        }

        body.sidebar-collapsed .admin-brand {
            display: none;
        }

        .admin-sidebar-menu {
            padding: 22px 12px;
            flex: 1;
        }

        .admin-menu-label {
            padding: 0 12px;
            margin-bottom: 12px;
            color: #8795b0;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        body.sidebar-collapsed .admin-menu-label {
            display: none;
        }

        .admin-menu-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 9px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            white-space: nowrap;
            transition: 0.2s;
        }

        .admin-menu-link:hover {
            background: rgba(255,255,255,0.09);
            color: white;
        }

        .admin-menu-link.active {
            background: var(--yellow);
            color: var(--navy);
            font-weight: bold;
        }

        .admin-menu-icon {
            width: 22px;
            min-width: 22px;
            text-align: center;
            font-size: 18px;
        }

        body.sidebar-collapsed .admin-menu-link {
            justify-content: center;
            padding: 13px 0;
        }

        body.sidebar-collapsed .admin-menu-text {
            display: none;
        }

        .admin-sidebar-footer {
            padding: 15px 12px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .admin-toggle {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 8px;
            background: rgba(255,255,255,0.1);
            color: white;
            cursor: pointer;
            font-size: 14px;
            text-align: left;
        }

        .admin-toggle:hover {
            background: rgba(255,255,255,0.18);
        }

        body.sidebar-collapsed .admin-toggle {
            text-align: center;
        }

        .admin-toggle-text {
            margin-left: 8px;
        }

        body.sidebar-collapsed .admin-toggle-text {
            display: none;
        }

        /* MAIN CONTENT */

        .admin-main {
            margin-left: var(--sidebar-large);
            min-height: 100vh;
            transition: margin-left 0.25s ease;
        }

        body.sidebar-collapsed .admin-main {
            margin-left: var(--sidebar-small);
        }

        .admin-topbar {
            height: 65px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .admin-topbar-title {
            font-size: 14px;
            font-weight: bold;
            color: var(--navy);
        }

        .admin-topbar-role {
            color: #718096;
            font-size: 13px;
        }

        /* COMPLAINT CONTENT */

        .main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 35px 24px 45px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            color: #101d3a;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #778198;
        }

        .table-wrapper {
            background: white;
            border-radius: 13px;
            padding: 20px;
            overflow-x: auto;
        }

        .table-wrapper table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        .table-wrapper th,
        .table-wrapper td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e8ebf2;
            vertical-align: middle;
        }

        .table-wrapper th {
            color: #101d3a;
            background: #f8f9fc;
        }

        .table-wrapper td {
            color: #566078;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-form {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 145px;
        }

        .status-form select {
            padding: 8px;
            border: 1px solid #dce1eb;
            border-radius: 7px;
        }

        .btn-update {
            background: #101d3a;
            color: white;
            border: none;
            padding: 8px 10px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-update:hover {
            background: #1d3158;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #778198;
        }

        @media (max-width: 600px) {
            .admin-topbar {
                padding: 0 16px;
            }

            .main {
                padding: 25px 15px 35px;
            }

            .table-wrapper {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR ADMIN -->
<aside class="admin-sidebar">

    <div class="admin-sidebar-header">
        <div class="admin-logo">O</div>

        <div class="admin-brand">
            Onyx's Laundry
            <small>Admin Panel</small>
        </div>
    </div>

    <nav class="admin-sidebar-menu">

        <div class="admin-menu-label">MENU UTAMA</div>

        <a href="index.php?page=dashboard-admin"
           class="admin-menu-link <?= $currentPage === 'dashboard-admin' ? 'active' : '' ?>">
            <span class="admin-menu-icon">⌂</span>
            <span class="admin-menu-text">Dashboard</span>
        </a>

        <a href="index.php?page=admin-customers"
           class="admin-menu-link <?= $currentPage === 'admin-customers' ? 'active' : '' ?>">
            <span class="admin-menu-icon">♙</span>
            <span class="admin-menu-text">Data Pelanggan</span>
        </a>

        <a href="index.php?page=layanan"
           class="admin-menu-link <?= $currentPage === 'layanan' ? 'active' : '' ?>">
            <span class="admin-menu-icon">▤</span>
            <span class="admin-menu-text">Layanan dan Harga</span>
        </a>

        <a href="index.php?page=admin-orders"
           class="admin-menu-link <?= $currentPage === 'admin-orders' ? 'active' : '' ?>">
            <span class="admin-menu-icon">▣</span>
            <span class="admin-menu-text">Manajemen Pesanan</span>
        </a>

        <a href="index.php?page=admin-payments"
           class="admin-menu-link <?= $currentPage === 'admin-payments' ? 'active' : '' ?>">
            <span class="admin-menu-icon">▧</span>
            <span class="admin-menu-text">Manajemen Pembayaran</span>
        </a>

        <a href="index.php?page=admin-complaints"
           class="admin-menu-link <?= $currentPage === 'admin-complaints' ? 'active' : '' ?>">
            <span class="admin-menu-icon">✉</span>
            <span class="admin-menu-text">Data Komplain</span>
        </a>

    </nav>

    <div class="admin-sidebar-footer">
        <button type="button" class="admin-toggle" id="sidebarToggle">
            <span id="toggleIcon">«</span>
            <span class="admin-toggle-text">Perkecil Sidebar</span>
        </button>
    </div>

</aside>

<!-- MAIN CONTENT -->
<main class="admin-main">

    <div class="admin-topbar">
        <div class="admin-topbar-title">Data Komplain</div>
        <div class="admin-topbar-role">Administrator</div>
    </div>

    <div class="main">

        <section class="page-header">
            <h1>Data Komplain Pelanggan</h1>
            <p>Kelola dan pantau seluruh pengajuan komplain pelanggan.</p>
        </section>

        <?php if ($success): ?>
            <div class="alert success">
                <?= adminComplaintEscape($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error">
                <?= adminComplaintEscape($error) ?>
            </div>
        <?php endif; ?>

        <section class="table-wrapper">

            <?php if (empty($complaints)): ?>

                <div class="empty">
                    <h3>Belum Ada Komplain</h3>
                    <p>Belum ada pelanggan yang mengajukan komplain.</p>
                </div>

            <?php else: ?>

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pelanggan</th>
                            <th>Kode Pesanan</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Isi Komplain</th>
                            <th>Status</th>
                            <th>Ubah Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($complaints as $index => $complaint): ?>

                            <?php
                            $status = $complaint['status_penanganan'];
                            $statusColor = $statusColors[$status] ?? '#e8ebf2';
                            ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <?= adminComplaintEscape($complaint['nama_pelanggan']) ?>
                                </td>

                                <td>
                                    <?= adminComplaintEscape(
                                        $complaint['kode_pesanan'] ?? '-'
                                    ) ?>
                                </td>

                                <td>
                                    <?= adminComplaintEscape($complaint['waktu_pengajuan']) ?>
                                </td>

                                <td>
                                    <?= nl2br(adminComplaintEscape($complaint['isi'])) ?>
                                </td>

                                <td>
                                    <span
                                        class="status"
                                        style="background: <?= adminComplaintEscape($statusColor) ?>;"
                                    >
                                        <?= adminComplaintEscape($status) ?>
                                    </span>
                                </td>

                                <td>
                                    <form
                                        action="index.php?page=admin-complaint-update"
                                        method="POST"
                                        class="status-form"
                                    >
                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= adminComplaintEscape($_SESSION['csrf_token'] ?? '') ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id_komplain"
                                            value="<?= adminComplaintEscape($complaint['id_komplain']) ?>"
                                        >

                                        <select name="status_penanganan" required>
                                            <?php
                                            $statuses = [
                                                'Diajukan',
                                                'Diproses',
                                                'Selesai',
                                                'Ditolak'
                                            ];
                                            ?>

                                            <?php foreach ($statuses as $option): ?>
                                                <option
                                                    value="<?= adminComplaintEscape($option) ?>"
                                                    <?= $status === $option ? 'selected' : '' ?>
                                                >
                                                    <?= adminComplaintEscape($option) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>

                                        <button type="submit" class="btn-update">
                                            Simpan Status
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php endif; ?>

        </section>

    </div>

</main>

<script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    const toggleIcon = document.getElementById('toggleIcon');

    sidebarToggle.addEventListener('click', function () {
        document.body.classList.toggle('sidebar-collapsed');

        const isCollapsed = document.body.classList.contains('sidebar-collapsed');

        toggleIcon.textContent = isCollapsed ? '»' : '«';

        sidebarToggle.querySelector('.admin-toggle-text').textContent =
            isCollapsed ? 'Perbesar Sidebar' : 'Perkecil Sidebar';
    });
</script>

</body>
</html>
