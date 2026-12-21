
<?php

require_once __DIR__ . '/../Models/Payment.php';

class PaymentController
{
    /**
     * Menampilkan daftar pesanan untuk pembayaran.
     */
    public static function index(PDO $pdo): void
    {
        $orders = Payment::getAllOrders($pdo);

        require __DIR__ . '/../../views/admin/payments/index.php';
    }

    /**
     * Mencari pesanan berdasarkan nama pelanggan
     * dan menampilkan detail pesanan yang dipilih.
     */
    public static function search(PDO $pdo): void
    {
        $namaPelanggan = trim($_GET['nama_pelanggan'] ?? '');
        $idPesanan = trim($_GET['id_pesanan'] ?? '');

        $orders = [];
        $order = null;
        $payments = [];

        if ($namaPelanggan !== '') {
            $orders = Payment::searchOrdersByCustomer(
                $pdo,
                $namaPelanggan
            );

            if (empty($orders) && $idPesanan === '') {
                $_SESSION['error'] = 'Pesanan dengan nama pelanggan tersebut tidak ditemukan.';
            }
        }

        if ($idPesanan !== '') {
            $order = Payment::getOrderById($pdo, $idPesanan);

            if ($order) {
                $payments = Payment::getPaymentsByOrder(
                    $pdo,
                    $idPesanan
                );

                // Mempertahankan nama pelanggan dari data pesanan.
                $namaPelanggan = $order['nama_pelanggan'] ?? $namaPelanggan;
            } else {
                $_SESSION['error'] = 'Pesanan tidak ditemukan.';
            }
        }

        require __DIR__ . '/../../views/admin/payments/search.php';
    }

    /**
     * Memproses pembayaran pesanan.
     */
    public static function store(PDO $pdo): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=admin-payments');
            exit;
        }

        // Validasi CSRF.
        $csrfToken = $_POST['csrf_token'] ?? '';

        if (
            !is_string($csrfToken) ||
            !isset($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $csrfToken)
        ) {
            http_response_code(419);
            exit('Token CSRF tidak valid.');
        }

        $idPesanan = trim($_POST['id_pesanan'] ?? '');

        $nominalInput = $_POST['nominal'] ?? '';

        $nominal = filter_var(
            $nominalInput,
            FILTER_VALIDATE_FLOAT
        );

        // Mengambil nama pelanggan dari data pesanan.
        $namaPelanggan = '';
        $order = null;

        if ($idPesanan !== '') {
            $order = Payment::getOrderById($pdo, $idPesanan);

            if ($order) {
                $namaPelanggan = $order['nama_pelanggan'] ?? '';
            }
        }

        // Menyiapkan URL untuk kembali ke detail pesanan.
        $redirectUrl = 'index.php?page=admin-payment-search';

        $redirectParams = [];

        if ($namaPelanggan !== '') {
            $redirectParams['nama_pelanggan'] = $namaPelanggan;
        }

        if ($idPesanan !== '') {
            $redirectParams['id_pesanan'] = $idPesanan;
        }

        if (!empty($redirectParams)) {
            $redirectUrl .= '&' . http_build_query($redirectParams);
        }

        try {
            // Validasi data pembayaran.
            if (
                $idPesanan === '' ||
                $nominal === false ||
                $nominal <= 0
            ) {
                throw new InvalidArgumentException(
                    'Nominal pembayaran harus lebih dari 0.'
                );
            }

            if (!$order) {
                throw new InvalidArgumentException(
                    'Pesanan tidak ditemukan.'
                );
            }

            // Menyimpan pembayaran.
            Payment::create(
                $pdo,
                $idPesanan,
                (float) $nominal
            );

            $_SESSION['success'] = 'Pembayaran berhasil dicatat.';

        } catch (InvalidArgumentException $e) {
            $_SESSION['error'] = $e->getMessage();

        } catch (Throwable $e) {
            error_log($e->getMessage());

            $_SESSION['error'] = 'Terjadi kesalahan saat menyimpan pembayaran.';
        }

        // Kembali ke modal detail pesanan.
        header('Location: ' . $redirectUrl);
        exit;
    }
}
