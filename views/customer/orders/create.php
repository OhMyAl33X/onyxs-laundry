
<?php
$user = Auth::user();

function customerOrderEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$error = $_SESSION['flash_error'] ?? '';
$success = $_SESSION['flash_success'] ?? '';

unset($_SESSION['flash_error'], $_SESSION['flash_success']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pesanan - Onyx's Laundry</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .order-container {
            max-width: 850px;
            margin: 40px auto;
            padding: 25px;
        }

        .order-card {
            background: #fff;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        .order-row {
            display: grid;
            grid-template-columns: 2fr 1fr auto;
            gap: 12px;
            margin-bottom: 15px;
            align-items: end;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
        }

        .form-group select,
        .form-group input {
            width: 100%;
            padding: 11px;
            border: 1px solid #d5dbea;
            border-radius: 8px;
            box-sizing: border-box;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-primary {
            background: #142b52;
            color: white;
        }

        .btn-secondary {
            background: #e8edf5;
            color: #142b52;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .alert {
            padding: 13px;
            margin-bottom: 18px;
            border-radius: 8px;
            background: #ffe5e5;
            color: #a12626;
        }

        @media (max-width: 600px) {
            .order-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="order-container">

    <div style="margin-bottom: 20px;">
        <a href="index.php?page=customer-services">
            ← Kembali ke Daftar Layanan
        </a>
    </div>

    <div class="order-card">

        <h2>Buat Pesanan Laundry</h2>
        <p>Silakan pilih layanan dan masukkan jumlah laundry.</p>

        <?php if ($error): ?>
    <div class="alert">
        <?= customerOrderEscape($error) ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div style="
        padding: 13px;
        margin-bottom: 18px;
        border-radius: 8px;
        background: #d9f7e5;
        color: #176b3a;
    ">
        <?= customerOrderEscape($success) ?>
    </div>
<?php endif; ?>

        <?php if (empty($services)): ?>

            <p>Belum ada layanan laundry yang tersedia.</p>

        <?php else: ?>

            <form action="index.php?page=customer-order-store"
                  method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= customerOrderEscape($_SESSION['csrf_token'] ?? '') ?>"
                >

                <div id="order-items">

                    <div class="order-row">

                        <div class="form-group">
                            <label>Pilih Layanan</label>

                            <select name="items[0][id_layanan]" required>
                                <option value="">-- Pilih Layanan --</option>

                                <?php foreach ($services as $service): ?>
                                    <option value="<?= customerOrderEscape($service['id_layanan']) ?>">
                                        <?= customerOrderEscape($service['nama']) ?>
                                        - Rp<?= number_format((float) $service['harga'], 0, ',', '.') ?>
                                        / <?= customerOrderEscape($service['satuan']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Jumlah</label>

                            <input
                                type="number"
                                name="items[0][jumlah]"
                                min="0.01"
                                step="0.01"
                                placeholder="Contoh: 3"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <button
                                type="button"
                                class="btn btn-danger"
                                onclick="removeOrderItem(this)"
                                disabled
                            >
                                Hapus
                            </button>
                        </div>

                    </div>

                </div>

                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="addOrderItem()"
                >
                    + Tambah Layanan
                </button>

                <hr style="margin: 25px 0;">

                <button type="submit" class="btn btn-primary">
                    Buat Pesanan
                </button>

            </form>

        <?php endif; ?>

    </div>

</div>

<script>
let itemIndex = 1;

function addOrderItem() {
    const container = document.getElementById('order-items');

    const firstRow = container.querySelector('.order-row');
    const newRow = firstRow.cloneNode(true);

    newRow.querySelectorAll('select, input').forEach(function(input) {
        input.value = '';

        if (input.name.includes('[id_layanan]')) {
            input.name = `items[${itemIndex}][id_layanan]`;
        }

        if (input.name.includes('[jumlah]')) {
            input.name = `items[${itemIndex}][jumlah]`;
        }
    });

    const deleteButton = newRow.querySelector('button');
    deleteButton.disabled = false;

    container.appendChild(newRow);

    itemIndex++;
}

function removeOrderItem(button) {
    const container = document.getElementById('order-items');

    if (container.querySelectorAll('.order-row').length > 1) {
        button.closest('.order-row').remove();
    }
}
</script>

</body>
</html>
