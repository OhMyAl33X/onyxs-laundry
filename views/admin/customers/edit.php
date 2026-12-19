
<?php
/** @var array $customer */

$error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);
$error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);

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
    <title>Edit Pelanggan - Onyx's Laundry</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .customer-form-page {
            max-width: 750px;
            margin: 40px auto;
            padding: 0 24px;
            color: #14213d;
        }

        .customer-form-card {
            background: white;
            padding: 30px;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
        }

        .customer-form-description {
            color: #718096;
            margin-bottom: 25px;
        }

        .customer-form-group {
            margin-bottom: 20px;
        }

        .customer-form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .customer-form-group input,
        .customer-form-group textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        .customer-form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .customer-form-group input:focus,
        .customer-form-group textarea:focus {
            outline: 2px solid #f5c542;
            border-color: #14213d;
        }

        .customer-form-actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .customer-form-btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            background: #f5c542;
            color: #14213d;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .customer-form-cancel {
            background: #e9edf5;
            color: #14213d;
        }

        .customer-form-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .customer-required {
            color: #dc2626;
        }

        .customer-hint {
            color: #718096;
            font-size: 12px;
            margin-top: 6px;
        }
    </style>
</head>

<body>

<div class="customer-form-page">

    <a href="index.php?page=admin-customers"
       style="display:inline-block; margin-bottom:20px; color:#14213d; text-decoration:none;">
        &larr; Kembali ke Data Pelanggan
    </a>

    <div class="customer-form-card">

        <h1>Edit Pelanggan</h1>

        <p class="customer-form-description">
            Perbarui informasi pelanggan Onyx's Laundry.
        </p>

        <?php if ($error): ?>
            <div class="customer-form-error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=admin-customers-update">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e($_SESSION['csrf_token'] ?? '') ?>">

            <input type="hidden"
                   name="id_pengguna"
                   value="<?= e($customer['id_pengguna']) ?>">

            <div class="customer-form-group">
                <label for="nama">
                    Nama Lengkap <span class="customer-required">*</span>
                </label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    maxlength="100"
                    value="<?= e($customer['nama']) ?>"
                    required
                >
            </div>

            <div class="customer-form-group">
                <label for="username">
                    Username <span class="customer-required">*</span>
                </label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    maxlength="50"
                    value="<?= e($customer['username']) ?>"
                    required
                >
            </div>

            <div class="customer-form-group">
                <label for="password">Password Baru</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    placeholder="Kosongkan jika tidak diganti"
                >

                <p class="customer-hint">
                    Password lama tetap digunakan jika kolom ini dikosongkan.
                </p>
            </div>

            <div class="customer-form-group">
                <label for="no_kontak">
                    Nomor Kontak <span class="customer-required">*</span>
                </label>

                <input
                    type="tel"
                    id="no_kontak"
                    name="no_kontak"
                    maxlength="20"
                    value="<?= e($customer['no_kontak']) ?>"
                    required
                >
            </div>

            <div class="customer-form-group">
                <label for="alamat">Alamat</label>

                <textarea
                    id="alamat"
                    name="alamat"
                ><?= e($customer['alamat'] ?? '') ?></textarea>
            </div>

            <div class="customer-form-actions">

                <button type="submit" class="customer-form-btn">
                    Simpan Perubahan
                </button>

                <a href="index.php?page=admin-customers"
                   class="customer-form-btn customer-form-cancel">
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>
