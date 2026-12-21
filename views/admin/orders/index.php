
<?php
/** @var array $orders */

$orders = $orders ?? [];

$currentPage = $_GET['page'] ?? 'admin-orders';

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
    <title>Manajemen Pesanan - Onyx's Laundry</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        :root {
            --sidebar-large: 250px;
            --sidebar-small: 76px;
            --navy: #101d3a;
            --yellow: #f5c542;
            --page-bg: #f4f6fb;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--page-bg);
            font-family: Arial, sans-serif;
            color: #263248;
        }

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
            transition: width .25s ease;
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
            border-bottom: 1px solid rgba(255,255,255,.1);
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

        body.sidebar-collapsed .admin-brand,
        body.sidebar-collapsed .admin-menu-label,
        body.sidebar-collapsed .admin-menu-text {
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
            transition: .2s;
        }

        .admin-menu-link:hover {
            background: rgba(255,255,255,.09);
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

        .admin-sidebar-footer {
            padding: 15px 12px;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        .admin-toggle {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 8px;
            background: rgba(255,255,255,.1);
            color: white;
            cursor: pointer;
            font-size: 14px;
            text-align: left;
        }

        .admin-toggle:hover {
            background: rgba(255,255,255,.18);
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

        .admin-main {
            margin-left: var(--sidebar-large);
            min-height: 100vh;
            transition: margin-left .25s ease;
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

        .order-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 35px 25px;
            color: #172554;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .order-header h2 {
            margin: 0;
            color: #172554;
        }

        .order-header p {
            color: #718096;
        }

        .order-button {
            display: inline-block;
            padding: 11px 18px;
            background: var(--yellow);
            color: #172554;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
        }

        .order-button:hover {
            background: #eab52e;
        }

        .order-table-wrapper {
            overflow-x: auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }

        .order-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .order-table th,
        .order-table td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .order-table th {
            background: #172554;
            color: white;
        }

        .order-table tr:hover {
            background: #f8fafc;
        }

        .order-status,
        .order-payment {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .order-status {
            background: #e0e7ff;
            color: #1e3a8a;
        }

        .order-payment {
            background: #fef3c7;
            color: #92400e;
        }

        .order-detail-link {
            border: none;
            background: none;
            color: #1d4ed8;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
        }

        .order-detail-link:hover {
            text-decoration: underline;
        }

        .order-empty {
            padding: 30px;
            text-align: center;
            color: #64748b;
        }

        /* MODAL DETAIL */

        .order-modal {
            position: fixed;
            inset: 0;
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 25px;
            background: rgba(15, 23, 42, .58);
            backdrop-filter: blur(3px);
        }

        .order-modal.show {
            display: flex;
        }

        .order-modal-card {
            width: 100%;
            max-width: 850px;
            max-height: 88vh;
            overflow-y: auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
            animation: modalAppear .2s ease;
        }

        @keyframes modalAppear {
            from {
                opacity: 0;
                transform: translateY(15px) scale(.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .order-modal-header {
            position: sticky;
            top: 0;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 25px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
        }

        .order-modal-header h3 {
            margin: 0;
            color: var(--navy);
            font-size: 18px;
        }

        .order-modal-close {
            width: 35px;
            height: 35px;
            border: none;
            border-radius: 8px;
            background: #f1f5f9;
            color: #334155;
            font-size: 22px;
            cursor: pointer;
        }

        .order-modal-close:hover {
            background: #e2e8f0;
        }

        .order-modal-content {
            padding: 25px;
        }

        .order-modal-content .order-detail-page,
        .order-modal-content .order-detail-container {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 0;
        }

        .order-modal-content .order-detail-heading {
            display: none;
        }

        .order-modal-content .order-detail-card {
            margin: 0;
            box-shadow: none;
            border: none;
            padding: 0;
        }

        .order-modal-content .order-detail-actions,
        .order-modal-content .order-detail-back {
            display: none !important;
        }

        .order-modal-content .order-detail-total {
            margin-bottom: 10px;
        }

        .order-modal-loading,
        .order-modal-error {
            padding: 50px 20px;
            text-align: center;
            color: #64748b;
        }

        body.modal-open {
            overflow: hidden;
        }

        @media (max-width: 600px) {
            .admin-topbar {
                padding: 0 16px;
            }

            .order-container {
                padding: 25px 15px;
            }

            .order-modal {
                padding: 10px;
            }

            .order-modal-card {
                max-height: 94vh;
                border-radius: 12px;
            }

            .order-modal-content {
                padding: 18px;
            }

            .order-modal-header {
                padding: 16px 18px;
            }
        }
    </style>
</head>

<body>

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

<main class="admin-main">

    <div class="admin-topbar">
        <div class="admin-topbar-title">Manajemen Pesanan</div>
        <div class="admin-topbar-role">Administrator</div>
    </div>

    <div class="order-container">

        <div class="order-header">
            <div>
                <h2>Manajemen Pesanan</h2>
                <p>Daftar seluruh transaksi pesanan laundry.</p>
            </div>

            <a href="index.php?page=admin-orders-create" class="order-button">
                + Buat Pesanan
            </a>
        </div>

        <div class="order-table-wrapper">
            <table class="order-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Pesan</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($orders)): ?>

                        <tr>
                            <td colspan="8" class="order-empty">
                                Belum ada data pesanan.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($orders as $index => $item): ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <strong><?= e($item['kode_pesanan']) ?></strong>
                                </td>

                                <td><?= e($item['nama_pelanggan']) ?></td>

                                <td>
                                    <?= e(date('d-m-Y H:i', strtotime($item['tanggal_pesan']))) ?>
                                </td>

                                <td>
                                    Rp <?= number_format((float) $item['total_biaya'], 0, ',', '.') ?>
                                </td>

                                <td>
                                    <span class="order-status">
                                        <?= e($item['status']) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="order-payment">
                                        <?= e($item['status_bayar']) ?>
                                    </span>
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="order-detail-link"
                                        data-url="index.php?page=admin-orders-detail&id=<?= urlencode($item['id_pesanan']) ?>"
                                    >
                                        Detail
                                    </button>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>
            </table>
        </div>

    </div>

</main>

<!-- MODAL DETAIL PESANAN -->

<div class="order-modal" id="orderModal">

    <div class="order-modal-card">

        <div class="order-modal-header">
            <h3>Detail Pesanan</h3>

            <button type="button" class="order-modal-close" id="closeOrderModal">
                &times;
            </button>
        </div>

        <div class="order-modal-content" id="orderModalContent">
            <div class="order-modal-loading">
                Memuat detail pesanan...
            </div>
        </div>

    </div>

</div>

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

    const orderModal = document.getElementById('orderModal');
    const modalContent = document.getElementById('orderModalContent');
    const closeOrderModal = document.getElementById('closeOrderModal');

    function openOrderModal() {
        orderModal.classList.add('show');
        document.body.classList.add('modal-open');
    }

    function closeModal() {
        orderModal.classList.remove('show');
        document.body.classList.remove('modal-open');
        modalContent.innerHTML = '';
    }

    document.querySelectorAll('.order-detail-link').forEach(button => {
        button.addEventListener('click', async function () {
            const url = this.dataset.url;

            openOrderModal();

            modalContent.innerHTML = `
                <div class="order-modal-loading">
                    Memuat detail pesanan...
                </div>
            `;

            try {
                const response = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil data pesanan.');
                }

                const html = await response.text();
                const documentHTML = new DOMParser().parseFromString(html, 'text/html');

                const detailContent =
                    documentHTML.querySelector('.order-detail-page') ||
                    documentHTML.querySelector('.order-detail-container');

                if (!detailContent) {
                    throw new Error('Konten detail pesanan tidak ditemukan.');
                }

                modalContent.innerHTML = detailContent.outerHTML;

            } catch (error) {
                modalContent.innerHTML = `
                    <div class="order-modal-error">
                        ${error.message}
                    </div>
                `;
            }
        });
    });

    closeOrderModal.addEventListener('click', closeModal);

    orderModal.addEventListener('click', function (event) {
        if (event.target === orderModal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && orderModal.classList.contains('show')) {
            closeModal();
        }
    });
</script>

</body>
</html>
