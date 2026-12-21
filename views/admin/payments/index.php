
<?php

$orders = $orders ?? [];

$currentPage = $_GET['page'] ?? 'admin-payments';

function paymentIndexEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;

unset($_SESSION['success'], $_SESSION['error']);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Pembayaran - Onyx's Laundry</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>

        :root {
            --sidebar-large: 250px;
            --sidebar-small: 76px;
            --navy: #101d3a;
            --navy-light: #263c65;
            --yellow: #f5c542;
            --page-bg: #f4f6fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--page-bg);
            margin: 0;
            font-family: Arial, sans-serif;
            color: #263248;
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

        /* MAIN CONTENT */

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

        /* PAYMENT CONTENT */

        .payment-container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .payment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .payment-header h1 {
            color: #172b4d;
            margin: 0 0 8px;
        }

        .payment-header p {
            color: #718096;
            margin: 0;
        }

        .payment-card {
            background: white;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
            overflow-x: auto;
        }

        /* BUTTON UTAMA */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-family: Arial, sans-serif;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            background: var(--yellow);
            color: #172b4d;
            transition: all .2s ease;
        }

        .btn:hover {
            background: #e8b92d;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,.12);
        }

        .btn:active {
            transform: scale(.97);
        }

        /* SEARCH BUTTON */

        .btn-search {
            background: var(--navy);
            color: white;
            padding: 13px 20px;
            border-radius: 9px;
            font-size: 13px;
            letter-spacing: .1px;
            box-shadow: 0 3px 8px rgba(16,29,58,.12);
        }

        .btn-search:hover {
            background: var(--navy-light);
            color: white;
        }

        /* ALERT */

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        /* TABLE */

        .payment-card table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .payment-card th,
        .payment-card td {
            padding: 14px 12px;
            border-bottom: 1px solid #edf0f5;
            text-align: left;
        }

        .payment-card th {
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
        }

        .payment-card td {
            font-size: 14px;
        }

        .payment-card tbody tr:hover {
            background: #fafbff;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-lunas {
            background: #dcfce7;
            color: #166534;
        }

        .status-sebagian {
            background: #fef3c7;
            color: #92400e;
        }

        .status-belum {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #718096;
        }

        .payment-detail-button {
            min-width: 75px;
        }

        /* MODAL */

        .payment-modal {
            position: fixed;
            inset: 0;
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15,23,42,.58);
            backdrop-filter: blur(4px);
        }

        .payment-modal.show {
            display: flex;
        }

        .payment-modal-card {
            width: 100%;
            max-width: 850px;
            max-height: 90vh;
            overflow-y: auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
            animation: paymentModalAppear .2s ease;
        }

        @keyframes paymentModalAppear {
            from {
                opacity: 0;
                transform: translateY(15px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .payment-modal-header {
            position: sticky;
            top: 0;
            z-index: 5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 19px 24px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
        }

        .payment-modal-header h3 {
            margin: 0;
            color: var(--navy);
            font-size: 18px;
        }

        /* CLOSE BUTTON */

        .payment-modal-close {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 10px;
            background: #f1f5f9;
            color: #334155;
            font-size: 23px;
            cursor: pointer;
            transition: .2s;
        }

        .payment-modal-close:hover {
            background: #fee2e2;
            color: #dc2626;
            transform: rotate(90deg);
        }

        .payment-modal-content {
            padding: 25px;
        }

        .payment-modal-loading,
        .payment-modal-error {
            padding: 45px 20px;
            text-align: center;
            color: #64748b;
        }

        .payment-modal-error {
            color: #dc2626;
        }

        /* KONTEN MODAL YANG DIMUAT DARI HALAMAN LAIN */

        .payment-modal-content .container {
            max-width: none;
            margin: 0;
            padding: 0;
        }

        .payment-modal-content .header {
            display: none;
        }

        .payment-modal-content .card {
            margin-bottom: 18px;
            padding: 22px;
            border: 1px solid #edf0f5;
            box-shadow: 0 3px 12px rgba(0,0,0,.03);
            border-radius: 12px;
            background: white;
        }

        .payment-modal-content .card:last-child {
            margin-bottom: 0;
        }

        .payment-modal-content h3 {
            margin-top: 0;
            color: #172b4d;
        }

        .payment-modal-content .alert {
            margin-top: 12px;
        }

        /* INPUT PENCARIAN DAN FORM */

        #paymentModalContent input:not([type="hidden"]):not([type="radio"]):not([type="checkbox"]),
        #paymentModalContent select,
        #paymentModalContent textarea {
            width: 100%;
            min-height: 44px;
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            background: #fff;
            color: #263248;
            font-family: Arial, sans-serif;
            font-size: 14px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        #paymentModalContent input:focus,
        #paymentModalContent select:focus,
        #paymentModalContent textarea:focus {
            border-color: #29466f;
            box-shadow: 0 0 0 3px rgba(41,70,111,.10);
        }

        #paymentModalContent input::placeholder {
            color: #a0a9b7;
        }

        /* SEMUA TOMBOL DI DALAM MODAL */

        #paymentModalContent button,
        #paymentModalContent input[type="submit"],
        #paymentModalContent input[type="button"] {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;

            min-height: 40px !important;
            width: auto !important;
            max-width: 100% !important;

            padding: 10px 18px !important;

            border: none !important;
            border-radius: 8px !important;

            background: var(--navy) !important;
            color: white !important;

            font-family: Arial, sans-serif !important;
            font-size: 13px !important;
            font-weight: 600 !important;

            cursor: pointer !important;
            text-decoration: none !important;

            box-shadow: 0 3px 8px rgba(16,29,58,.12) !important;

            transition: all .2s ease !important;
        }

        #paymentModalContent button:hover,
        #paymentModalContent input[type="submit"]:hover,
        #paymentModalContent input[type="button"]:hover {
            background: #29466f !important;
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(16,29,58,.18) !important;
        }

        #paymentModalContent button:active,
        #paymentModalContent input[type="submit"]:active {
            transform: scale(.97);
        }

        #paymentModalContent button:focus-visible,
        #paymentModalContent input[type="submit"]:focus-visible {
            outline: 3px solid rgba(23,43,77,.2) !important;
            outline-offset: 3px !important;
        }

        /* TOMBOL SIMPAN PEMBAYARAN */

        #paymentModalContent .payment-form button[type="submit"],
        #paymentModalContent .payment-save-btn {
            min-width: 190px !important;
            min-height: 45px !important;
            padding: 13px 24px !important;
            border-radius: 9px !important;
            background: #172b4d !important;
            color: #ffffff !important;
            font-size: 14px !important;
        }

        #paymentModalContent .payment-form button[type="submit"]:hover,
        #paymentModalContent .payment-save-btn:hover {
            background: #29466f !important;
        }

        /* TOMBOL PENCARIAN PELANGGAN */

        #paymentModalContent form button[type="submit"] {
            margin-top: 10px;
        }

        body.payment-modal-open {
            overflow: hidden;
        }

        /* RESPONSIVE */

        @media (max-width: 600px) {

            .admin-topbar {
                padding: 0 16px;
            }

            .payment-container {
                padding: 0 15px;
            }

            .payment-card {
                padding: 16px;
            }

            .payment-modal {
                padding: 10px;
            }

            .payment-modal-card {
                max-height: 94vh;
            }

            .payment-modal-content {
                padding: 16px;
            }

            .payment-modal-header {
                padding: 16px;
            }

            .payment-modal-header h3 {
                font-size: 16px;
            }

            .payment-modal-content .info-grid {
                grid-template-columns: 1fr;
            }

            #paymentModalContent button[type="submit"] {
                width: 100% !important;
            }
        }

    </style>
</head>

<body>

<!-- SIDEBAR -->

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

            <span class="admin-toggle-text">
                Perkecil Sidebar
            </span>

        </button>

    </div>

</aside>

<!-- MAIN CONTENT -->

<main class="admin-main">

    <div class="admin-topbar">

        <div class="admin-topbar-title">
            Manajemen Pembayaran
        </div>

        <div class="admin-topbar-role">
            Administrator
        </div>

    </div>

    <div class="payment-container">

        <div class="payment-header">

            <div>

                <h1>Manajemen Pembayaran</h1>

                <p>
                    Kelola pembayaran DP dan pelunasan pesanan pelanggan.
                </p>

            </div>

        </div>

        <?php if ($success): ?>

            <div class="alert alert-success">
                <?= paymentIndexEscape($success) ?>
            </div>

        <?php endif; ?>

        <?php if ($error): ?>

            <div class="alert alert-error">
                <?= paymentIndexEscape($error) ?>
            </div>

        <?php endif; ?>

        <div class="payment-card">

            <h3>Daftar Pesanan</h3>

            <p style="color:#718096; margin-bottom:20px;">

                Pilih pesanan untuk melihat rincian dan mencatat pembayaran.

            </p>

            <button
                type="button"
                class="btn btn-search"
                id="openPaymentSearch"
                style="margin-bottom:20px;"
            >

                <span>⌕</span>
                Cari Pesanan Berdasarkan Nama

            </button>

            <table>

                <thead>

                    <tr>

                        <th>No.</th>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total Tagihan</th>
                        <th>Sudah Dibayar</th>
                        <th>Sisa Tagihan</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if (empty($orders)): ?>

                        <tr>

                            <td colspan="8" class="empty">
                                Belum ada pesanan.
                            </td>

                        </tr>

                    <?php else: ?>

                        <?php foreach ($orders as $index => $order): ?>

                            <?php

                            $total = (float) $order['total_biaya'];

                            $dibayar = (float) $order['total_dibayar'];

                            $sisa = max(0, $total - $dibayar);

                            $status = $order['status_bayar'];

                            $statusClass = 'status-belum';

                            if ($status === 'Lunas') {
                                $statusClass = 'status-lunas';
                            } elseif ($status === 'Dibayar Sebagian') {
                                $statusClass = 'status-sebagian';
                            }

                            ?>

                            <tr>

                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td>

                                    <strong>
                                        <?= paymentIndexEscape($order['kode_pesanan']) ?>
                                    </strong>

                                </td>

                                <td>
                                    <?= paymentIndexEscape($order['nama_pelanggan']) ?>
                                </td>

                                <td>
                                    Rp <?= number_format($total, 0, ',', '.') ?>
                                </td>

                                <td>
                                    Rp <?= number_format($dibayar, 0, ',', '.') ?>
                                </td>

                                <td>
                                    Rp <?= number_format($sisa, 0, ',', '.') ?>
                                </td>

                                <td>

                                    <span class="status <?= $statusClass ?>">

                                        <?= paymentIndexEscape($status) ?>

                                    </span>

                                </td>

                                <td>

                                    <button
                                        type="button"
                                        class="btn payment-detail-button"
                                        data-id="<?= paymentIndexEscape($order['id_pesanan']) ?>"
                                        data-name="<?= paymentIndexEscape($order['nama_pelanggan']) ?>"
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

<!-- MODAL PEMBAYARAN -->

<div class="payment-modal" id="paymentModal">

    <div class="payment-modal-card">

        <div class="payment-modal-header">

            <h3>
                Pencarian dan Detail Pembayaran
            </h3>

            <button
                type="button"
                class="payment-modal-close"
                id="closePaymentModal"
                aria-label="Tutup modal"
            >

                &times;

            </button>

        </div>

        <div
            class="payment-modal-content"
            id="paymentModalContent"
        >

            <div class="payment-modal-loading">
                Memuat halaman pembayaran...
            </div>

        </div>

    </div>

</div>

<script>

// ==========================================
// SIDEBAR
// ==========================================

const sidebarToggle = document.getElementById('sidebarToggle');

const toggleIcon = document.getElementById('toggleIcon');

sidebarToggle.addEventListener('click', function () {

    document.body.classList.toggle('sidebar-collapsed');

    const isCollapsed =
        document.body.classList.contains('sidebar-collapsed');

    toggleIcon.textContent = isCollapsed ? '»' : '«';

    sidebarToggle.querySelector('.admin-toggle-text').textContent =
        isCollapsed ? 'Perbesar Sidebar' : 'Perkecil Sidebar';

});


// ==========================================
// MODAL PEMBAYARAN
// ==========================================

const paymentModal = document.getElementById('paymentModal');

const paymentModalContent =
    document.getElementById('paymentModalContent');

const closePaymentModalButton =
    document.getElementById('closePaymentModal');

let paymentRequestController = null;

function openPaymentModal() {

    paymentModal.classList.add('show');

    document.body.classList.add('payment-modal-open');

}

function closePaymentModalWindow() {

    if (paymentRequestController) {
        paymentRequestController.abort();
        paymentRequestController = null;
    }

    paymentModal.classList.remove('show');

    document.body.classList.remove('payment-modal-open');

    paymentModalContent.innerHTML = '';

}

function showPaymentLoading(message = 'Memuat data pembayaran...') {

    paymentModalContent.innerHTML = `
        <div class="payment-modal-loading">
            ${message}
        </div>
    `;

}

function showPaymentError(message) {

    const errorBox = document.createElement('div');

    errorBox.className = 'payment-modal-error';

    errorBox.textContent = message;

    paymentModalContent.replaceChildren(errorBox);

}


// ==========================================
// MEMUAT KONTEN PEMBAYARAN
// ==========================================

async function loadPaymentSearch(
    namaPelanggan = '',
    idPesanan = ''
) {

    if (paymentRequestController) {
        paymentRequestController.abort();
    }

    paymentRequestController = new AbortController();

    const currentController = paymentRequestController;

    openPaymentModal();

    showPaymentLoading();

    const params = new URLSearchParams({
        page: 'admin-payment-search'
    });

    if (namaPelanggan) {
        params.set('nama_pelanggan', namaPelanggan);
    }

    if (idPesanan) {
        params.set('id_pesanan', idPesanan);
    }

    try {

        const response = await fetch(
            'index.php?' + params.toString(),
            {
                method: 'GET',

                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },

                signal: currentController.signal
            }
        );

        if (!response.ok) {
            throw new Error('Halaman pembayaran gagal dimuat.');
        }

        const html = await response.text();

        const parsed = new DOMParser().parseFromString(
            html,
            'text/html'
        );

        const content = parsed.querySelector(
            '.payment-modal-overlay'
        );

        if (!content) {
            throw new Error('Konten pembayaran tidak ditemukan.');
        }

        if (paymentRequestController !== currentController) {
            return;
        }

        paymentModalContent.innerHTML = content.outerHTML;

    } catch (error) {

        if (error.name === 'AbortError') {
            return;
        }

        showPaymentError(error.message);

    }

}


// ==========================================
// FORM PENCARIAN DAN PEMBAYARAN
// ==========================================

paymentModalContent.addEventListener(
    'submit',
    async function (event) {

        const form = event.target;

        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        // FORM PENCATATAN PEMBAYARAN

        if (form.querySelector('[name="nominal"]')) {

            event.preventDefault();

            const formData = new FormData(form);

            const action = form.getAttribute('action') || 'index.php';

            showPaymentLoading('Menyimpan pembayaran...');

            try {

                const response = await fetch(action, {

                    method: 'POST',

                    body: formData,

                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }

                });

                if (!response.ok) {
                    throw new Error('Pembayaran gagal diproses.');
                }

                const html = await response.text();

                const parsed = new DOMParser().parseFromString(
                    html,
                    'text/html'
                );

                const content = parsed.querySelector(
                    '.payment-modal-overlay'
                );

                if (!content) {
                    throw new Error('Hasil pembayaran tidak ditemukan.');
                }

                paymentModalContent.innerHTML = content.outerHTML;

            } catch (error) {

                showPaymentError(error.message);

            }

            return;

        }


        // FORM PENCARIAN PELANGGAN

        if (form.querySelector('[name="nama_pelanggan"]')) {

            event.preventDefault();

            const formData = new FormData(form);

            const nama = String(
                formData.get('nama_pelanggan') || ''
            ).trim();

            if (!nama) {

                alert('Masukkan nama pelanggan terlebih dahulu.');

                return;

            }

            await loadPaymentSearch(nama);

        }

    }
);


// ==========================================
// TOMBOL DI DALAM MODAL
// ==========================================

paymentModalContent.addEventListener(
    'click',
    function (event) {

        // MEMILIH PESANAN

        const orderButton = event.target.closest(
            '[data-payment-order-id]'
        );

        if (orderButton) {

            event.preventDefault();

            const idPesanan =
                orderButton.dataset.paymentOrderId;

            const namaPelanggan =
                orderButton.dataset.paymentCustomerName || '';

            if (idPesanan) {

                loadPaymentSearch(
                    namaPelanggan,
                    idPesanan
                );

            }

            return;

        }


        // KEMBALI KE HASIL PENCARIAN

        const backButton = event.target.closest(
            '#paymentBackToSearch'
        );

        if (backButton) {

            event.preventDefault();

            const searchInput =
                paymentModalContent.querySelector(
                    '[name="nama_pelanggan"]'
                );

            const namaPelanggan = searchInput
                ? searchInput.value.trim()
                : '';

            loadPaymentSearch(namaPelanggan);

        }

    }
);


// ==========================================
// TOMBOL CARI PESANAN
// ==========================================

document.getElementById('openPaymentSearch').addEventListener(
    'click',
    function () {

        loadPaymentSearch();

    }
);


// ==========================================
// TOMBOL DETAIL PESANAN
// ==========================================

document.querySelectorAll('.payment-detail-button').forEach(
    button => {

        button.addEventListener('click', function () {

            loadPaymentSearch(
                this.dataset.name || '',
                this.dataset.id || ''
            );

        });

    }
);


// ==========================================
// MENUTUP MODAL
// ==========================================

closePaymentModalButton.addEventListener(
    'click',
    closePaymentModalWindow
);

paymentModal.addEventListener('click', function (event) {

    if (event.target === paymentModal) {

        closePaymentModalWindow();

    }

});

document.addEventListener('keydown', function (event) {

    if (
        event.key === 'Escape' &&
        paymentModal.classList.contains('show')
    ) {

        closePaymentModalWindow();

    }

});

</script>

</body>
</html>
