
<?php
/** @var array $order */
/** @var array $details */

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$namaPelanggan = $order['nama_pelanggan'] ?? '-';
$noKontak = $order['no_kontak'] ?? '-';
$alamat = $order['alamat'] ?? '-';
?>

<style>
.order-detail-page {
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
    padding: 30px 24px 45px;
    color: #172554;
}

.order-detail-heading {
    margin-bottom: 24px;
}

.order-detail-heading h2 {
    margin: 0 0 7px;
    font-size: 25px;
    font-weight: 700;
    color: #101d3a;
}

.order-detail-heading p {
    margin: 0;
    color: #64748b;
    font-size: 14px;
}

.order-detail-card {
    background: #fff;
    border: 1px solid #e8edf5;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 8px 30px rgba(15, 23, 42, .07);
}

.order-section {
    margin-bottom: 30px;
}

.order-section:last-child {
    margin-bottom: 0;
}

.order-section-title {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 18px;
    padding-bottom: 13px;
    border-bottom: 1px solid #edf0f5;
    font-size: 17px;
    font-weight: 700;
    color: #172554;
}

.order-section-title::before {
    content: "";
    width: 4px;
    height: 20px;
    background: #f5c542;
    border-radius: 5px;
}

.order-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

.order-info-item {
    padding: 16px 18px;
    background: #f8fafc;
    border: 1px solid #eef1f6;
    border-radius: 10px;
    min-width: 0;
}

.order-info-item small {
    display: block;
    color: #64748b;
    font-size: 12px;
    margin-bottom: 8px;
}

.order-info-item strong {
    display: block;
    color: #172554;
    font-size: 14px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.order-status {
    display: inline-flex;
    align-items: center;
    width: fit-content;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    background: #e0e7ff;
    color: #3730a3;
}

.order-payment {
    display: inline-flex;
    align-items: center;
    width: fit-content;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    background: #fef3c7;
    color: #92400e;
}

.order-info-full {
    grid-column: 1 / -1;
}

.order-table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #edf0f5;
    border-radius: 10px;
}

.order-table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
}

.order-table th {
    padding: 14px 16px;
    background: #101d3a;
    color: #fff;
    text-align: left;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.order-table td {
    padding: 15px 16px;
    border-bottom: 1px solid #edf0f5;
    color: #334155;
    font-size: 13px;
}

.order-table tbody tr:last-child td {
    border-bottom: none;
}

.order-table tbody tr:hover {
    background: #f8fafc;
}

.order-table-empty {
    text-align: center;
    color: #94a3b8 !important;
    padding: 25px !important;
}

.order-total {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 15px;
    margin-top: 20px;
    padding: 18px 20px;
    background: #f8fafc;
    border-radius: 10px;
}

.order-total span {
    color: #64748b;
    font-size: 14px;
}

.order-total strong {
    color: #101d3a;
    font-size: 21px;
    font-weight: 800;
}

.order-detail-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 22px;
}

.order-back-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 19px;
    background: #101d3a;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    transition: .2s;
}

.order-back-button:hover {
    background: #24375e;
    color: white;
    transform: translateY(-1px);
}

@media (max-width: 700px) {
    .order-detail-page {
        padding: 20px 14px 30px;
    }

    .order-detail-card {
        padding: 20px 16px;
    }

    .order-info-grid {
        grid-template-columns: 1fr;
    }

    .order-info-full {
        grid-column: auto;
    }

    .order-total {
        flex-direction: column;
        align-items: flex-end;
        gap: 5px;
    }
}
</style>

<div class="order-detail-page">

    <div class="order-detail-heading">
        <h2>Detail Pesanan</h2>
        <p>Informasi lengkap transaksi laundry.</p>
    </div>

    <div class="order-detail-card">

        <section class="order-section">

            <h3 class="order-section-title">Informasi Pesanan</h3>

            <div class="order-info-grid">

                <div class="order-info-item">
                    <small>Kode Pesanan</small>
                    <strong><?= e($order['kode_pesanan'] ?? '-') ?></strong>
                </div>

                <div class="order-info-item">
                    <small>Tanggal Pesan</small>
                    <strong>
                        <?= !empty($order['tanggal_pesan'])
                            ? e(date('d-m-Y H:i', strtotime($order['tanggal_pesan'])))
                            : '-' ?>
                    </strong>
                </div>

                <div class="order-info-item">
                    <small>Estimasi Selesai</small>
                    <strong>
                        <?= !empty($order['estimasi_selesai'])
                            ? e(date('d-m-Y H:i', strtotime($order['estimasi_selesai'])))
                            : 'Belum ditentukan' ?>
                    </strong>
                </div>

                <div class="order-info-item">
                    <small>Status Pengerjaan</small>
                    <span class="order-status">
                        <?= e($order['status'] ?? '-') ?>
                    </span>
                </div>

                <div class="order-info-item">
                    <small>Status Pembayaran</small>
                    <span class="order-payment">
                        <?= e($order['status_bayar'] ?? '-') ?>
                    </span>
                </div>

            </div>

        </section>

        <section class="order-section">

            <h3 class="order-section-title">Informasi Pelanggan</h3>

            <div class="order-info-grid">

                <div class="order-info-item">
                    <small>Nama Pelanggan</small>
                    <strong><?= e($namaPelanggan) ?></strong>
                </div>

                <div class="order-info-item">
                    <small>Nomor Kontak</small>
                    <strong><?= e($noKontak) ?></strong>
                </div>

                <div class="order-info-item order-info-full">
                    <small>Alamat</small>
                    <strong><?= e($alamat) ?></strong>
                </div>

            </div>

        </section>

        <section class="order-section">

            <h3 class="order-section-title">Rincian Layanan</h3>

            <div class="order-table-wrapper">

                <table class="order-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Layanan</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($details)): ?>

                            <tr>
                                <td colspan="5" class="order-table-empty">
                                    Belum ada rincian layanan.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($details as $index => $item): ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= e($item['nama_layanan']) ?></td>
                                    <td>
                                        <?= e($item['jumlah']) ?>
                                        <?= e($item['satuan']) ?>
                                    </td>
                                    <td>
                                        Rp <?= number_format(
                                            (float) $item['harga_saat_pesan'],
                                            0,
                                            ',',
                                            '.'
                                        ) ?>
                                    </td>
                                    <td>
                                        Rp <?= number_format(
                                            (float) $item['subtotal'],
                                            0,
                                            ',',
                                            '.'
                                        ) ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>
                </table>

            </div>

            <div class="order-total">
                <span>Total Biaya</span>
                <strong>
                    Rp <?= number_format(
                        (float) ($order['total_biaya'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>
            </div>

        </section>

    </div>

    <div class="order-detail-actions">
        <a href="index.php?page=admin-orders" class="order-back-button">
            Kembali ke Daftar Pesanan
        </a>
    </div>

</div>
