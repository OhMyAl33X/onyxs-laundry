
<?php

require_once __DIR__ . '/../Models/OrderStatus.php';

class OrderStatusController
{
    public static function index(PDO $pdo): void
    {
        $orders = OrderStatus::getAll($pdo);

        require __DIR__ . '/../../views/staff/orders/index.php';
    }

    public static function detail(PDO $pdo): void
    {
        $id = trim($_GET['id'] ?? '');

        if ($id === '') {
            http_response_code(400);
            exit('ID pesanan tidak valid.');
        }

        $order = OrderStatus::getById($pdo, $id);

        if (!$order) {
            http_response_code(404);
            exit('Pesanan tidak ditemukan.');
        }

        $history = OrderStatus::getHistory($pdo, $id);
        $nextStatus = OrderStatus::getNextStatus($order['status']);

        require __DIR__ . '/../../views/staff/orders/detail.php';
    }

    public static function update(PDO $pdo): void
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
            exit('Token keamanan tidak valid.');
        }

        $id = trim($_POST['id_pesanan'] ?? '');
        $newStatus = trim($_POST['status'] ?? '');
        $catatan = trim($_POST['catatan'] ?? '');

        if ($id === '' || $newStatus === '') {
            $_SESSION['flash_error'] = 'Data perubahan status tidak lengkap.';
        } else {
            try {
                OrderStatus::updateStatus(
                    $pdo,
                    $id,
                    $newStatus,
                    $catatan !== '' ? $catatan : null
                );

                $_SESSION['flash_success'] =
                    'Status pesanan berhasil diperbarui.';

            } catch (InvalidArgumentException $e) {
                $_SESSION['flash_error'] = $e->getMessage();

            } catch (Throwable $e) {
                error_log(
                    'Gagal memperbarui status: ' . $e->getMessage()
                );

                $_SESSION['flash_error'] =
                    'Status pesanan gagal diperbarui.';
            }
        }

        header(
            'Location: index.php?page=staff-order-detail&id=' .
            urlencode($id)
        );

        exit;
    }
}
