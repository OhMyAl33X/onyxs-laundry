
<?php

require_once __DIR__ . '/../Models/CustomerOrder.php';

class CustomerOrderController
{
    /**
     * Menampilkan form pembuatan pesanan.
     */
    public static function create(PDO $pdo): void
    {
        $user = Auth::user();

        $services = CustomerOrder::getServices($pdo);

        require __DIR__ . '/../../views/customer/orders/create.php';
    }

    /**
     * Menyimpan pesanan pelanggan.
     */
    public static function store(PDO $pdo): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode permintaan tidak diizinkan.');
        }

        $csrfToken = $_POST['csrf_token'] ?? '';

        if (
            !is_string($csrfToken) ||
            !hash_equals($_SESSION['csrf_token'] ?? '', $csrfToken)
        ) {
            http_response_code(419);
            exit('Token keamanan tidak valid.');
        }

        $user = Auth::user();
        $items = $_POST['items'] ?? [];

        if (!is_array($items)) {
            $_SESSION['flash_error'] = 'Format data layanan tidak valid.';

            header('Location: index.php?page=customer-order-create');
            exit;
        }

        try {

            $idPesanan = CustomerOrder::create(
                $pdo,
                $user['id_pengguna'],
                $items
            );

            $_SESSION['flash_success'] = 'Pesanan berhasil dibuat.';

            header(
                'Location: index.php?page=customer-order-detail&id=' .
                urlencode($idPesanan)
            );
            exit;

        } catch (InvalidArgumentException $e) {

            $_SESSION['flash_error'] = $e->getMessage();

        } catch (Throwable $e) {

            error_log(
                'Gagal membuat pesanan pelanggan: ' . $e->getMessage()
            );

            $_SESSION['flash_error'] =
                'Pesanan gagal dibuat. Silakan coba kembali.';
        }

        header('Location: index.php?page=customer-order-create');
        exit;
    }

    /**
     * Menampilkan daftar pesanan pelanggan.
     */
    public static function index(PDO $pdo): void
    {
        $user = Auth::user();

        $orders = CustomerOrder::getAllByCustomer(
            $pdo,
            $user['id_pengguna']
        );

        require __DIR__ . '/../../views/customer/orders/index.php';
    }

    /**
     * Menampilkan detail pesanan pelanggan.
     */
    public static function detail(PDO $pdo): void
    {
        $user = Auth::user();

        $idPesanan = $_GET['id'] ?? '';

        if (!is_string($idPesanan) || $idPesanan === '') {
            http_response_code(400);
            exit('ID pesanan tidak valid.');
        }

        $order = CustomerOrder::getByIdForCustomer(
            $pdo,
            $idPesanan,
            $user['id_pengguna']
        );

        if (!$order) {
            http_response_code(404);
            exit('Pesanan tidak ditemukan.');
        }

        $details = CustomerOrder::getOrderDetails(
            $pdo,
            $idPesanan
        );

        $history = CustomerOrder::getOrderHistory(
            $pdo,
            $idPesanan
        );

        require __DIR__ . '/../../views/customer/orders/detail.php';
    }
}
