
<?php
$success = $_SESSION['flash_success'] ?? '';
$error = $_SESSION['flash_error'] ?? '';

unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$currentPage = $_GET['page'] ?? 'admin-customers';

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
    <title>Data Pelanggan - Onyx's Laundry</title>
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
            margin: 0;
            background: var(--page-bg);
            color: #14213d;
            font-family: Arial, sans-serif;
        }

        /* SIDEBAR */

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

        /* CUSTOMER PAGE */

        .customer-page {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 24px;
            color: #14213d;
        }

        .customer-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .customer-header h1 {
            margin-bottom: 8px;
        }

        .customer-header p {
            color: #718096;
            margin: 0;
        }

        .customer-btn {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 8px;
            background: #f5c542;
            color: #14213d;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .customer-btn:hover {
            background: #eab52e;
        }

        .customer-btn-secondary {
            background: #e9edf5;
            color: #14213d;
        }

        .customer-btn-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .customer-alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .customer-success {
            background: #dcfce7;
            color: #166534;
        }

        .customer-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .customer-table-wrapper {
            overflow-x: auto;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .customer-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .customer-table th,
        .customer-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .customer-table th {
            background: #14213d;
            color: white;
        }

        .customer-table tr:last-child td {
            border-bottom: none;
        }

        .customer-actions {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .customer-actions .customer-btn {
            padding: 7px 11px;
            font-size: 12px;
        }

        .customer-actions form {
            margin: 0;
        }

        .customer-empty {
            text-align: center !important;
            color: #718096;
            padding: 35px !important;
        }

        @media (max-width: 600px) {
            .admin-topbar {
                padding: 0 16px;
            }

            .customer-page {
                padding: 0 15px;
            }

            .customer-header {
                align-items: flex-start;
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
        <div class="admin-topbar-title">Data Pelanggan</div>
        <div class="admin-topbar-role">Administrator</div>
    </div>

    <div class="customer-page">

        <div class="customer-header">
            <div>
                <h1>Data Pelanggan</h1>
                <p>Kelola informasi pelanggan Onyx's Laundry.</p>
            </div>

            <a href="index.php?page=admin-customers-create"
               class="customer-btn">
                + Tambah Pelanggan
            </a>
        </div>

        <?php if ($success): ?>
            <div class="customer-alert customer-success">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="customer-alert customer-error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <div class="customer-table-wrapper">
            <table class="customer-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pelanggan</th>
                        <th>Username</th>
                        <th>Nomor Kontak</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($customers)): ?>

                        <tr>
                            <td colspan="6" class="customer-empty">
                                Belum ada data pelanggan.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($customers as $index => $customer): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td><?= e($customer['nama']) ?></td>

                                <td><?= e($customer['username']) ?></td>

                                <td><?= e($customer['no_kontak']) ?></td>

                                <td><?= e($customer['alamat'] ?? '-') ?></td>

                                <td>
                                    <div class="customer-actions">

                                        <a href="index.php?page=admin-customers-detail&id=<?= urlencode($customer['id_pengguna']) ?>"
                                           class="customer-btn customer-btn-secondary">
                                            Detail
                                        </a>

                                        <a href="index.php?page=admin-customers-edit&id=<?= urlencode($customer['id_pengguna']) ?>"
                                           class="customer-btn">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="index.php?page=admin-customers-delete"
                                              onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?');">

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= e($_SESSION['csrf_token'] ?? '') ?>">

                                            <input type="hidden"
                                                   name="id_pengguna"
                                                   value="<?= e($customer['id_pengguna']) ?>">

                                            <button type="submit"
                                                    class="customer-btn customer-btn-danger">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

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
