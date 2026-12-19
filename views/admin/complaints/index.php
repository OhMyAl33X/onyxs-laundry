
<?php
$complaints = $complaints ?? [];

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
        body {
            background: #f4f6fb;
            min-height: 100vh;
        }

        .main {
            padding-top: 45px;
            padding-bottom: 45px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #101d3a;
            text-decoration: none;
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

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e8ebf2;
            vertical-align: middle;
        }

        th {
            color: #101d3a;
            background: #f8f9fc;
        }

        td {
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
    </style>
</head>

<body>

<main class="container main">

    <a href="index.php?page=dashboard-admin" class="back">
        &larr; Kembali ke Dashboard
    </a>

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

</main>

</body>
</html>
