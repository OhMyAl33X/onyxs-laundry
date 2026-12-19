
<?php

require_once __DIR__ . '/../Models/Order.php';

class OrderController
{
    public static function index(PDO $pdo): void
    {
        $orders = Order::getAll($pdo);

        require __DIR__ . '/../../views/admin/orders/index.php';
    }

    public static function create(PDO $pdo): void
    {
        $customers = Order::getCustomers($pdo);
        $services = Order::getServices($pdo);

        require __DIR__ . '/../../views/admin/orders/create.php';
    }

    public static function store(PDO $pdo): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        $csrfToken = $_POST['csrf_token'] ?? '';

        if (
            !is_string($csrfToken) ||
            !hash_equals($_SESSION['csrf_token'] ?? '', $csrfToken)
        ) {
            http_response_code(419);
            exit('Token keamanan tidak valid. Silakan muat ulang halaman.');
        }

        $idPelanggan = trim($_POST['id_pelanggan'] ?? '');
        $items = $_POST['items'] ?? [];

        if (!is_array($items)) {
            $_SESSION['flash_error'] = 'Format detail layanan tidak valid.';
            header('Location: index.php?page=admin-orders-create');
            exit;
        }

        try {
            $idPesanan = Order::create($pdo, [
                'id_pelanggan' => $idPelanggan,
                'items' => $items
            ]);

            header(
                'Location: index.php?page=admin-orders-detail&id=' .
                urlencode($idPesanan)
            );
            exit;

        } catch (InvalidArgumentException $e) {
            $_SESSION['flash_error'] = $e->getMessage();

            header('Location: index.php?page=admin-orders-create');
            exit;

        } catch (Throwable $e) {
            error_log('Gagal menyimpan pesanan: ' . $e->getMessage());

            $_SESSION['flash_error'] =
                'Pesanan gagal disimpan. Periksa kembali data dan database.';

            header('Location: index.php?page=admin-orders-create');
            exit;
        }
    }

    public static function detail(PDO $pdo): void
    {
        $id = trim($_GET['id'] ?? '');

        if ($id === '') {
            http_response_code(400);
            exit('ID pesanan tidak valid.');
        }

        $order = Order::getById($pdo, $id);

        if (!$order) {
            http_response_code(404);
            exit('Pesanan tidak ditemukan.');
        }

        $details = Order::getDetails($pdo, $id);

        require __DIR__ . '/../../views/admin/orders/detail.php';
    }
}
