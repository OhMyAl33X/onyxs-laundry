
<?php

require_once __DIR__ . '/../Models/Customer.php';

class CustomerController
{
    /**
     * Menampilkan daftar pelanggan.
     */
    public static function index(PDO $pdo): void
    {
        $customers = Customer::getAll($pdo);

        require __DIR__ . '/../../views/admin/customers/index.php';
    }

    /**
     * Menampilkan formulir tambah pelanggan.
     */
    public static function create(): void
    {
        require __DIR__ . '/../../views/admin/customers/create.php';
    }

    /**
     * Menyimpan pelanggan baru.
     */
    public static function store(PDO $pdo): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=admin-customers');
            exit;
        }

        if (!self::validateCsrf()) {
            self::setError('Permintaan tidak valid. Silakan coba lagi.');
            header('Location: index.php?page=admin-customers-create');
            exit;
        }

        $data = [
            'nama' => trim($_POST['nama'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'no_kontak' => trim($_POST['no_kontak'] ?? ''),
            'alamat' => trim($_POST['alamat'] ?? '')
        ];

        if (
            $data['nama'] === '' ||
            $data['username'] === '' ||
            $data['password'] === '' ||
            $data['no_kontak'] === ''
        ) {
            self::setError('Nama, username, password, dan nomor kontak wajib diisi.');
            header('Location: index.php?page=admin-customers-create');
            exit;
        }

        if (
            !is_string($data['password']) ||
            strlen($data['password']) < 8
        ) {
            self::setError('Password minimal harus 8 karakter.');
            header('Location: index.php?page=admin-customers-create');
            exit;
        }

        try {
            Customer::create($pdo, $data);

            $_SESSION['flash_success'] = 'Pelanggan berhasil ditambahkan.';
            header('Location: index.php?page=admin-customers');
            exit;

        } catch (PDOException $e) {
            error_log('Create customer error: ' . $e->getMessage());

            self::setError(
                'Gagal menambahkan pelanggan. Username mungkin sudah digunakan.'
            );

            header('Location: index.php?page=admin-customers-create');
            exit;
        }
    }

    /**
     * Menampilkan formulir edit pelanggan.
     */
    public static function edit(PDO $pdo): void
    {
        $id = $_GET['id'] ?? '';

        if (!is_string($id) || $id === '') {
            http_response_code(400);
            exit('ID pelanggan tidak valid.');
        }

        $customer = Customer::getById($pdo, $id);

        if (!$customer) {
            http_response_code(404);
            exit('Data pelanggan tidak ditemukan.');
        }

        require __DIR__ . '/../../views/admin/customers/edit.php';
    }

    /**
     * Memperbarui data pelanggan.
     */
    public static function update(PDO $pdo): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=admin-customers');
            exit;
        }

        if (!self::validateCsrf()) {
            self::setError('Permintaan tidak valid. Silakan coba lagi.');
            header('Location: index.php?page=admin-customers');
            exit;
        }

        $id = $_POST['id_pengguna'] ?? '';

        if (!is_string($id) || $id === '') {
            http_response_code(400);
            exit('ID pelanggan tidak valid.');
        }

        $data = [
            'nama' => trim($_POST['nama'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'no_kontak' => trim($_POST['no_kontak'] ?? ''),
            'alamat' => trim($_POST['alamat'] ?? '')
        ];

        if (
            $data['nama'] === '' ||
            $data['username'] === '' ||
            $data['no_kontak'] === ''
        ) {
            self::setError('Nama, username, dan nomor kontak wajib diisi.');
            header('Location: index.php?page=admin-customers-edit&id=' . urlencode($id));
            exit;
        }

        if (
            !is_string($data['password']) ||
            ($data['password'] !== '' && strlen($data['password']) < 8)
        ) {
            self::setError('Password baru minimal harus 8 karakter.');
            header('Location: index.php?page=admin-customers-edit&id=' . urlencode($id));
            exit;
        }

        try {
            $customer = Customer::getById($pdo, $id);

            if (!$customer) {
                http_response_code(404);
                exit('Data pelanggan tidak ditemukan.');
            }

            Customer::update($pdo, $id, $data);

            $_SESSION['flash_success'] = 'Data pelanggan berhasil diperbarui.';
            header('Location: index.php?page=admin-customers');
            exit;

        } catch (PDOException $e) {
            error_log('Update customer error: ' . $e->getMessage());

            self::setError(
                'Gagal memperbarui data. Username mungkin sudah digunakan.'
            );

            header('Location: index.php?page=admin-customers-edit&id=' . urlencode($id));
            exit;
        }
    }

    /**
     * Menampilkan detail pelanggan.
     */
    public static function detail(PDO $pdo): void
    {
        $id = $_GET['id'] ?? '';

        if (!is_string($id) || $id === '') {
            http_response_code(400);
            exit('ID pelanggan tidak valid.');
        }

        $customer = Customer::getById($pdo, $id);

        if (!$customer) {
            http_response_code(404);
            exit('Data pelanggan tidak ditemukan.');
        }

        require __DIR__ . '/../../views/admin/customers/detail.php';
    }

    /**
     * Menghapus pelanggan.
     */
    public static function delete(PDO $pdo): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode permintaan tidak diizinkan.');
        }

        if (!self::validateCsrf()) {
            http_response_code(403);
            exit('Permintaan tidak valid.');
        }

        $id = $_POST['id_pengguna'] ?? '';

        if (!is_string($id) || $id === '') {
            http_response_code(400);
            exit('ID pelanggan tidak valid.');
        }

        try {
            $customer = Customer::getById($pdo, $id);

            if (!$customer) {
                self::setError('Data pelanggan tidak ditemukan.');
                header('Location: index.php?page=admin-customers');
                exit;
            }

            $deleted = Customer::delete($pdo, $id);

            if (!$deleted) {
                self::setError(
                    'Pelanggan tidak dapat dihapus karena memiliki riwayat pesanan.'
                );
            } else {
                $_SESSION['flash_success'] = 'Pelanggan berhasil dihapus.';
            }

            header('Location: index.php?page=admin-customers');
            exit;

        } catch (PDOException $e) {
            error_log('Delete customer error: ' . $e->getMessage());

            self::setError('Gagal menghapus data pelanggan.');
            header('Location: index.php?page=admin-customers');
            exit;
        }
    }

    /**
     * Memeriksa token CSRF.
     */
    private static function validateCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? '';

        return is_string($token) &&
            hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }

    /**
     * Menyimpan pesan kesalahan.
     */
    private static function setError(string $message): void
    {
        $_SESSION['flash_error'] = $message;
    }
}
