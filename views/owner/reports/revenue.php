
<?php

$revenue = $revenue ?? [
    'jumlah_pembayaran' => 0,
    'total_pendapatan' => 0
];

$tanggalMulai = $tanggalMulai ?? null;
$tanggalSelesai = $tanggalSelesai ?? null;

$currentPage = $_GET['page'] ?? '';

function formatRevenueRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pendapatan - Onyx's Laundry</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f6fb;
            color: #26334d;
            font-family: Arial, sans-serif;
        }

        /* Sidebar */
        .owner-sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #101d3a;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 5px 12px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }

        .sidebar-brand h2 {
            color: #f5c542;
            font-size: 19px;
            margin: 0 0 7px;
        }

        .sidebar-brand p {
            color: #aeb8cb;
            font-size: 12px;
            margin: 0;
        }

        .sidebar-menu {
            margin-top: 28px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 8px;
            color: #c4ccda;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #f5c542;
            color: #101d3a;
            font-weight: bold;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
            border-top: 1px solid rgba(255,255,255,0.12);
        }

        .logout-button {
            width: 100%;
            padding: 12px;
            background: rgba(255,255,255,0.08);
            color: white;
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.2s;
        }

        .logout-button:hover {
            background: #d94b4b;
            border-color: #d94b4b;
        }

        /* Main */
        .owner-main {
            min-height: 100vh;
            margin-left: 245px;
            padding: 32px;
        }

        .top-header {
            margin-bottom: 30px;
        }

        .top-header h1 {
            color: #101d3a;
            font-size: 25px;
            margin: 0 0 7px;
        }

        .top-header p {
            color: #8490a5;
            font-size: 14px;
            margin: 0;
        }

        /* Filter */
        .filter-box {
            background: white;
            padding: 25px;
            border-radius: 13px;
            border: 1px solid #e8ebf2;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(16,29,58,0.03);
        }

        .filter-title {
            color: #101d3a;
            font-size: 16px;
            margin: 0 0 20px;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            gap: 15px;
        }

        .form-group {
            flex: 1;
            min-width: 180px;
        }

        .form-group label {
            display: block;
            color: #34415b;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce1eb;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #263e6b;
            box-shadow: 0 0 0 3px rgba(38,62,107,0.08);
        }

        .btn-filter,
        .btn-reset {
            padding: 12px 20px;
            border-radius: 7px;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-filter {
            background: #101d3a;
            color: white;
            border: none;
        }

        .btn-filter:hover {
            background: #263e6b;
        }

        .btn-reset {
            background: #e8ebf2;
            color: #101d3a;
        }

        .btn-reset:hover {
            background: #dce1eb;
        }

        /* Revenue cards */
        .revenue-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .revenue-card {
            background: white;
            padding: 28px;
            border-radius: 13px;
            border: 1px solid #e8ebf2;
            box-shadow: 0 3px 12px rgba(16,29,58,0.03);
            transition: 0.2s;
        }

        .revenue-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 18px rgba(16,29,58,0.07);
        }

        .revenue-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #edf1fa;
            color: #263e6b;
            border-radius: 10px;
            font-size: 17px;
            margin-bottom: 20px;
        }

        .revenue-card:nth-child(2) .revenue-icon {
            background: #e5f5ec;
            color: #25804d;
        }

        .revenue-card p {
            color: #8490a5;
            font-size: 13px;
            margin: 0 0 12px;
        }

        .revenue-card h2 {
            color: #101d3a;
            font-size: 26px;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .revenue-card .total {
            color: #16834a;
        }

        /* Responsive */
        @media (max-width: 1000px) {
            .owner-sidebar {
                width: 210px;
            }

            .owner-main {
                margin-left: 210px;
                padding: 25px;
            }
        }

        @media (max-width: 700px) {
            .owner-sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 17px;
            }

            .sidebar-brand {
                padding: 5px 8px 15px;
            }

            .sidebar-menu {
                display: flex;
                overflow-x: auto;
                gap: 7px;
                margin-top: 15px;
                padding-bottom: 5px;
            }

            .sidebar-menu a {
                flex-shrink: 0;
                margin: 0;
                padding: 10px 12px;
                font-size: 12px;
            }

            .menu-icon {
                display: none;
            }

            .sidebar-bottom {
                display: none;
            }

            .owner-main {
                margin-left: 0;
                padding: 20px 15px;
            }

            .top-header h1 {
                font-size: 21px;
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            .form-group {
                width: 100%;
            }

            .btn-filter,
            .btn-reset {
                text-align: center;
            }

            .revenue-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .revenue-card {
                padding: 22px;
            }

            .revenue-card h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<aside class="owner-sidebar">

    <div class="sidebar-brand">
        <h2>ONYX'S LAUNDRY</h2>
        <p>Management System</p>
    </div>

    <nav class="sidebar-menu">

        <a href="index.php?page=dashboard-pemilik">
            <span class="menu-icon">⌂</span>
            Dashboard
        </a>

        <a href="index.php?page=owner-summary">
            <span class="menu-icon">▦</span>
            Ringkasan
        </a>

        <a href="index.php?page=owner-revenue"
           class="<?= $currentPage === 'owner-revenue' ? 'active' : '' ?>">
            <span class="menu-icon">↗</span>
            Pendapatan
        </a>

        <a href="index.php?page=owner-complaints"
           class="<?= $currentPage === 'owner-complaints' ? 'active' : '' ?>">
            <span class="menu-icon">✉</span>
            Pengaduan
        </a>

    </nav>

    <div class="sidebar-bottom">
        <form action="index.php?page=logout" method="POST">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            >

            <button type="submit" class="logout-button">
                Keluar dari Akun
            </button>
        </form>
    </div>

</aside>

<!-- Main Content -->
<main class="owner-main">

    <header class="top-header">
        <h1>Pendapatan</h1>
        <p>Lihat total pembayaran yang berhasil diterima berdasarkan periode tanggal.</p>
    </header>

    <!-- Filter Tanggal -->
    <section class="filter-box">

        <h3 class="filter-title">Filter Periode Pendapatan</h3>

        <form action="index.php" method="GET" class="filter-form">

            <input type="hidden" name="page" value="owner-revenue">

            <div class="form-group">
                <label for="tanggal_mulai">Tanggal Mulai</label>
                <input
                    type="date"
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    value="<?= htmlspecialchars($tanggalMulai ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="form-group">
                <label for="tanggal_selesai">Tanggal Selesai</label>
                <input
                    type="date"
                    id="tanggal_selesai"
                    name="tanggal_selesai"
                    value="<?= htmlspecialchars($tanggalSelesai ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <button type="submit" class="btn-filter">
                Tampilkan
            </button>

            <a href="index.php?page=owner-revenue" class="btn-reset">
                Reset
            </a>

        </form>

    </section>

    <!-- Data Pendapatan -->
    <section class="revenue-grid">

        <article class="revenue-card">
            <div class="revenue-icon">▦</div>

            <p>Jumlah Pembayaran Berhasil</p>

            <h2>
                <?= number_format((int) $revenue['jumlah_pembayaran'], 0, ',', '.') ?>
                Transaksi
            </h2>
        </article>

        <article class="revenue-card">
            <div class="revenue-icon">Rp</div>

            <p>Total Pendapatan Diterima</p>

            <h2 class="total">
                <?= formatRevenueRupiah((float) $revenue['total_pendapatan']) ?>
            </h2>
        </article>

    </section>

</main>

</body>
</html>
