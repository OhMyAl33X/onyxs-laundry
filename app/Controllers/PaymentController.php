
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
     * Mencari pesanan berdasarkan kode.
     */
    public static function search(PDO $pdo): void
    {
        $kodePesanan = trim($_GET['kode_pesanan'] ?? '');

        $order = null;
        $payments = [];

        if ($kodePesanan !== '') {
            $order = Payment::getOrderByCode(
                $pdo,
                $kodePesanan
            );

            if ($order) {
                $payments = Payment::getPaymentsByOrder(
                    $pdo,
                    $order['id_pesanan']
                );
            } else {
                $_SESSION['error'] = 'Pesanan tidak ditemukan.';
            }
        }

        require __DIR__ . '/../../views/admin/payments/search.php';
    }

    /**
     * Memproses pembayaran.
     */
    public static function store(PDO $pdo): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=admin-payments');
            exit;
        }

        if (
            !isset($_POST['csrf_token']) ||
            !hash_equals(
                $_SESSION['csrf_token'] ?? '',
                $_POST['csrf_token']
            )
        ) {
            http_response_code(419);
            exit('Token CSRF tidak valid.');
        }

        $idPesanan = trim($_POST['id_pesanan'] ?? '');
        $nominal = filter_var(
            $_POST['nominal'] ?? null,
            FILTER_VALIDATE_FLOAT
        );

        try {
            if ($idPesanan === '' || $nominal === false) {
                throw new InvalidArgumentException(
                    'Data pembayaran tidak valid.'
                );
            }

            Payment::create(
                $pdo,
                $idPesanan,
                (float) $nominal
            );

            $_SESSION['success'] = 'Pembayaran berhasil dicatat.';

            header(
                'Location: index.php?page=admin-payment-search&kode_pesanan=' .
                urlencode(
                    Payment::getOrderCodeById($pdo, $idPesanan)
                )
            );
            exit;

        } catch (InvalidArgumentException $e) {
            $_SESSION['error'] = $e->getMessage();

            header('Location: index.php?page=admin-payments');
            exit;

        } catch (Throwable $e) {
            error_log($e->getMessage());

            $_SESSION['error'] = 'Terjadi kesalahan saat menyimpan pembayaran.';

            header('Location: index.php?page=admin-payments');
            exit;
        }
    }
}
