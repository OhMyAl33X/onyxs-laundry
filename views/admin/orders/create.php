
<?php
/** @var array $customers */
/** @var array $services */
/** @param mixed $value */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);
?>

<style>
.order-form-container {
    max-width: 1000px;
    padding: 25px;
    color: #172554;
}

.order-form-container h2 {
    margin-bottom: 8px;
}

.order-form-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
}

.order-field {
    margin-bottom: 20px;
}

.order-field label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}

.order-field input,
.order-field select {
    width: 100%;
    padding: 11px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    box-sizing: border-box;
}

.order-items {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    min-width: 650px;
}

.order-items th,
.order-items td {
    padding: 12px;
    border-bottom: 1px solid #e5e7eb;
    text-align: left;
}

.order-items th {
    background: #172554;
    color: white;
}

.order-items input,
.order-items select {
    width: 100%;
    padding: 9px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    box-sizing: border-box;
}

.order-table-wrapper {
    overflow-x: auto;
}

.order-add-button,
.order-submit-button {
    background: #facc15;
    color: #172554;
    border: none;
    padding: 11px 17px;
    border-radius: 7px;
    font-weight: 600;
    cursor: pointer;
}

.order-remove-button {
    background: #fee2e2;
    color: #b91c1c;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
}

.order-total {
    margin-top: 22px;
    text-align: right;
    font-size: 20px;
    font-weight: 700;
}

.order-actions {
    display: flex;
    gap: 12px;
    margin-top: 25px;
    flex-wrap: wrap;
}

.order-back-button {
    padding: 11px 17px;
    background: #e2e8f0;
    color: #172554;
    text-decoration: none;
    border-radius: 7px;
}

.order-error {
    padding: 12px;
    margin-bottom: 20px;
    background: #fee2e2;
    color: #991b1b;
    border-radius: 7px;
}
</style>

<div class="order-form-container">

    <h2>Buat Pesanan Baru</h2>
    <p>Masukkan informasi pelanggan dan layanan laundry.</p>

    <div class="order-form-card">

        <?php if ($error): ?>
            <div class="order-error"><?= e($error) ?></div>
        <?php endif; ?>

        <?php if (empty($customers)): ?>

            <p>Belum ada pelanggan. Tambahkan data pelanggan terlebih dahulu.</p>

        <?php elseif (empty($services)): ?>

            <p>Belum ada layanan aktif. Tambahkan layanan terlebih dahulu.</p>

        <?php else: ?>

            <form method="POST" action="index.php?page=admin-orders-store">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['csrf_token'] ?? '') ?>"
                >

                <div class="order-field">
                    <label for="id_pelanggan">Pilih Pelanggan</label>

                    <select name="id_pelanggan" id="id_pelanggan" required>
                        <option value="">-- Pilih Pelanggan --</option>

                        <?php foreach ($customers as $customer): ?>
                            <option value="<?= e($customer['id_pengguna']) ?>">
                                <?= e($customer['nama']) ?>
                                - <?= e($customer['no_kontak']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <h3>Detail Layanan</h3>

                <div class="order-table-wrapper">
                    <table class="order-items">

                        <thead>
                            <tr>
                                <th>Layanan</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="order-items-body"></tbody>

                    </table>
                </div>

                <button
                    type="button"
                    class="order-add-button"
                    onclick="addOrderItem()"
                    style="margin-top: 15px;"
                >
                    + Tambah Layanan
                </button>

                <div class="order-total">
                    Total: <span id="order-total">Rp 0</span>
                </div>

                <div class="order-actions">
                    <button type="submit" class="order-submit-button">
                        Simpan Pesanan
                    </button>

                    <a href="index.php?page=admin-orders" class="order-back-button">
                        Kembali
                    </a>
                </div>

            </form>

        <?php endif; ?>

    </div>
</div>

<script>
const orderServices = <?= json_encode(
    $services,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
) ?>;

let orderItemCount = 0;

function formatRupiah(value) {
    return 'Rp ' + Number(value).toLocaleString('id-ID');
}

function addOrderItem() {
    const tbody = document.getElementById('order-items-body');
    const row = document.createElement('tr');

    const options = orderServices.map(service => `
        <option value="${escapeHtml(service.id_layanan)}">
            ${escapeHtml(service.nama)}
        </option>
    `).join('');

    row.innerHTML = `
        <td>
            <select name="items[${orderItemCount}][id_layanan]"
                    class="service-select"
                    required>
                <option value="">-- Pilih Layanan --</option>
                ${options}
            </select>
        </td>

        <td>
            <input type="number"
                   name="items[${orderItemCount}][jumlah]"
                   class="quantity-input"
                   min="0.01"
                   step="0.01"
                   value="1"
                   required>
        </td>

        <td class="price-cell">Rp 0</td>

        <td class="subtotal-cell">Rp 0</td>

        <td>
            <button type="button"
                    class="order-remove-button"
                    onclick="removeOrderItem(this)">
                Hapus
            </button>
        </td>
    `;

    tbody.appendChild(row);

    row.querySelector('.service-select').addEventListener('change', calculateOrderTotal);
    row.querySelector('.quantity-input').addEventListener('input', calculateOrderTotal);

    orderItemCount++;

    calculateOrderTotal();
}

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, character => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[character]);
}

function removeOrderItem(button) {
    button.closest('tr').remove();
    calculateOrderTotal();
}

function calculateOrderTotal() {
    const rows = document.querySelectorAll('#order-items-body tr');
    let total = 0;

    rows.forEach(row => {
        const serviceId = row.querySelector('.service-select').value;
        const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;

        const service = orderServices.find(item =>
            item.id_layanan === serviceId
        );

        const price = service ? Number(service.harga) : 0;
        const subtotal = price * quantity;

        row.querySelector('.price-cell').textContent = formatRupiah(price);
        row.querySelector('.subtotal-cell').textContent = formatRupiah(subtotal);

        total += subtotal;
    });

    document.getElementById('order-total').textContent = formatRupiah(total);
}
</script>
