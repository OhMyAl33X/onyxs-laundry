<?php
$services = ServiceController::index($pdo);

$success = $_SESSION['service_success'] ?? '';
$error = $_SESSION['service_error'] ?? '';

unset($_SESSION['service_success'], $_SESSION['service_error']);

function serviceEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Layanan - Onyx's Laundry</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .service-wrapper {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .service-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .service-form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .service-form input,
        .service-form select {
            width: 100%;
            padding: 11px;
            border: 1px solid #d5dce5;
            border-radius: 7px;
            box-sizing: border-box;
        }

        .service-form button,
        .action-button {
            border: none;
            padding: 10px 15px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .primary-button {
            background: #facc15;
            color: #172554;
        }

        .edit-button {
            background: #dbeafe;
            color: #1e40af;
        }

        .toggle-button {
            background: #fee2e2;
            color: #991b1b;
        }

        .service-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .service-table th,
        .service-table td {
            padding: 13px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        .service-table th {
            background: #f1f5f9;
        }

        .status-active {
            color: #15803d;
            font-weight: bold;
        }

        .status-inactive {
            color: #b91c1c;
            font-weight: bold;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #1e3a8a;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 700px) {
            .service-form {
                grid-template-columns: 1fr;
            }

            .table-scroll {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="container">
        <h2>Onyx's Laundry</h2>
        <a href="index.php?page=dashboard-admin">Dashboard</a>
    </div>
</header>

<main class="service-wrapper">

    <a class="back-link" href="index.php?page=dashboard-admin">
        ← Kembali ke Dashboard
    </a>

    <h1>Pengelolaan Layanan</h1>
    <p>Tambah dan kelola layanan serta harga laundry.</p>

    <?php if ($success): ?>
        <div class="alert-success">
            <?= serviceEscape($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert-error">
            <?= serviceEscape($error) ?>
        </div>
    <?php endif; ?>

    <section class="service-card">
        <h2>Tambah Layanan Baru</h2>

        <form
            action="index.php?page=layanan-tambah"
            method="POST"
            class="service-form"
        >
            <input
                type="hidden"
                name="csrf_token"
                value="<?= serviceEscape($_SESSION['csrf_token']) ?>"
            >

            <div>
                <label>Nama Layanan</label>
                <input
                    type="text"
                    name="nama"
                    maxlength="80"
                    placeholder="Contoh: Cuci Kering"
                    required
                >
            </div>

            <div>
                <label>Harga (Rp)</label>
                <input
                    type="number"
                    name="harga"
                    min="0"
                    step="0.01"
                    placeholder="Contoh: 7000"
                    required
                >
            </div>

            <div>
                <label>Durasi Standar (jam)</label>
                <input
                    type="number"
                    name="durasi_standar"
                    min="1"
                    step="1"
                    placeholder="Contoh: 24"
                    required
                >
            </div>

            <div>
                <label>Satuan</label>
                <select name="satuan" required>
                    <option value="">Pilih satuan</option>
                    <option value="kg">Kilogram (kg)</option>
                    <option value="pcs">Pieces (pcs)</option>
                </select>
            </div>

            <button type="submit" class="primary-button">
                Tambahkan Layanan
            </button>
        </form>
    </section>

    <section class="service-card">
        <h2>Daftar Layanan</h2>

        <div class="table-scroll">
            <table class="service-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Durasi</th>
                        <th>Satuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($services)): ?>
                        <tr>
                            <td colspan="6">Belum ada layanan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($services as $service): ?>
                            <tr>
                                <td><?= serviceEscape($service['nama']) ?></td>

                                <td>
                                    Rp <?= number_format((float) $service['harga'], 0, ',', '.') ?>
                                </td>

                                <td>
                                    <?= serviceEscape($service['durasi_standar']) ?> jam
                                </td>

                                <td><?= serviceEscape($service['satuan']) ?></td>

                                <td>
                                    <?php if ($service['aktif']): ?>
                                        <span class="status-active">Aktif</span>
                                    <?php else: ?>
                                        <span class="status-inactive">Tidak Aktif</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="action-button edit-button"
                                        onclick="editService(
                                            <?= htmlspecialchars(json_encode($service['id_layanan']), ENT_QUOTES, 'UTF-8') ?>,
                                            <?= htmlspecialchars(json_encode($service['nama']), ENT_QUOTES, 'UTF-8') ?>,
                                            <?= htmlspecialchars(json_encode($service['harga']), ENT_QUOTES, 'UTF-8') ?>,
                                            <?= (int) $service['durasi_standar'] ?>,
                                            <?= htmlspecialchars(json_encode($service['satuan']), ENT_QUOTES, 'UTF-8') ?>
                                        )"
                                    >
                                        Edit
                                    </button>

                                    <form
                                        action="index.php?page=layanan-status"
                                        method="POST"
                                        style="display:inline;"
                                        onsubmit="return confirm('Ubah status layanan ini?')"
                                    >
                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= serviceEscape($_SESSION['csrf_token']) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id_layanan"
                                            value="<?= serviceEscape($service['id_layanan']) ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="action-button toggle-button"
                                        >
                                            <?= $service['aktif'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="service-card" id="edit-form" style="display:none;">
        <h2>Edit Layanan</h2>

        <form
            action="index.php?page=layanan-edit"
            method="POST"
            class="service-form"
        >
            <input
                type="hidden"
                name="csrf_token"
                value="<?= serviceEscape($_SESSION['csrf_token']) ?>"
            >

            <input type="hidden" name="id_layanan" id="edit-id">

            <div>
                <label>Nama Layanan</label>
                <input type="text" name="nama" id="edit-nama" maxlength="80" required>
            </div>

            <div>
                <label>Harga (Rp)</label>
                <input type="number" name="harga" id="edit-harga" min="0" step="0.01" required>
            </div>

            <div>
                <label>Durasi Standar (jam)</label>
                <input type="number" name="durasi_standar" id="edit-durasi" min="1" step="1" required>
            </div>

            <div>
                <label>Satuan</label>
                <select name="satuan" id="edit-satuan" required>
                    <option value="kg">Kilogram (kg)</option>
                    <option value="pcs">Pieces (pcs)</option>
                </select>
            </div>

            <button type="submit" class="primary-button">
                Simpan Perubahan
            </button>

            <button
                type="button"
                class="action-button edit-button"
                onclick="document.getElementById('edit-form').style.display='none'"
            >
                Batal
            </button>
        </form>
    </section>

</main>

<script>
function editService(id, nama, harga, durasi, satuan) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-nama').value = nama;
    document.getElementById('edit-harga').value = harga;
    document.getElementById('edit-durasi').value = durasi;
    document.getElementById('edit-satuan').value = satuan;

    const form = document.getElementById('edit-form');
    form.style.display = 'block';
    form.scrollIntoView({ behavior: 'smooth' });
}
</script>

</body>
</html>