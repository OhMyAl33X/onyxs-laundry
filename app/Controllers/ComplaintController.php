
<?php

require_once __DIR__ . '/../Models/Complaint.php';

class ComplaintController
{
    /**
     * Menampilkan daftar komplain pelanggan.
     */
    public static function customerIndex(PDO $pdo): void
    {
        $user = Auth::user();

        $complaints = Complaint::getByCustomer(
            $pdo,
            $user['id_pengguna']
        );

        require __DIR__ . '/../../views/customer/complaints/index.php';
    }

    /**
     * Menampilkan form pengajuan komplain.
     */
    public static function customerCreate(PDO $pdo): void
    {
        $query = $pdo->prepare(
            "SELECT
                id_pesanan,
                kode_pesanan
            FROM pesanan
            WHERE id_pelanggan = :id_pelanggan
            ORDER BY tanggal_pesan DESC"
        );

        $query->execute([
            'id_pelanggan' => Auth::user()['id_pengguna']
        ]);

        $orders = $query->fetchAll();

        require __DIR__ . '/../../views/customer/complaints/create.php';
    }

    /**
     * Menyimpan komplain pelanggan.
     */
    public static function customerStore(PDO $pdo): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=customer-complaints');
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

        $idPelanggan = Auth::user()['id_pengguna'];
        $idPesanan = trim($_POST['id_pesanan'] ?? '');
        $isi = trim($_POST['isi'] ?? '');

        try {
            Complaint::create(
                $pdo,
                $idPelanggan,
                $idPesanan !== '' ? $idPesanan : null,
                $isi
            );

            $_SESSION['success'] = 'Komplain berhasil diajukan.';

            header('Location: index.php?page=customer-complaints');
            exit;

        } catch (InvalidArgumentException $e) {
            $_SESSION['error'] = $e->getMessage();

            header('Location: index.php?page=customer-complaint-create');
            exit;

        } catch (Throwable $e) {
            error_log($e->getMessage());

            $_SESSION['error'] = 'Terjadi kesalahan saat mengajukan komplain.';

            header('Location: index.php?page=customer-complaint-create');
            exit;
        }
    }

    /**
     * Menampilkan detail komplain pelanggan.
     */
    public static function customerDetail(PDO $pdo): void
    {
        $idKomplain = trim($_GET['id'] ?? '');

        if ($idKomplain === '') {
            http_response_code(400);
            exit('ID komplain tidak valid.');
        }

        $complaint = Complaint::getByIdForCustomer(
            $pdo,
            $idKomplain,
            Auth::user()['id_pengguna']
        );

        if (!$complaint) {
            http_response_code(404);
            exit('Komplain tidak ditemukan.');
        }

        require __DIR__ . '/../../views/customer/complaints/detail.php';
    }

        /**
     * Menampilkan daftar komplain untuk pemilik.
     */
    public static function ownerIndex(PDO $pdo): void
    {
        $complaints = Complaint::getAll($pdo);

        require __DIR__ . '/../../views/owner/complaints/index.php';
    }

    /**
     * Menampilkan seluruh komplain untuk admin.
     */
    public static function adminIndex(PDO $pdo): void
    {
        $complaints = Complaint::getAll($pdo);

        require __DIR__ . '/../../views/admin/complaints/index.php';
    }


    /**
     * Memperbarui status komplain oleh admin.
     */
    public static function adminUpdateStatus(PDO $pdo): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=admin-complaints');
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

        $idKomplain = trim($_POST['id_komplain'] ?? '');
        $status = trim($_POST['status_penanganan'] ?? '');

        try {
            if ($idKomplain === '') {
                throw new InvalidArgumentException(
                    'ID komplain tidak valid.'
                );
            }

            $updated = Complaint::updateStatus(
                $pdo,
                $idKomplain,
                $status
            );

            if (!$updated) {
                throw new InvalidArgumentException(
                    'Komplain tidak ditemukan atau status tidak berubah.'
                );
            }

            $_SESSION['success'] = 'Status komplain berhasil diperbarui.';

        } catch (InvalidArgumentException $e) {
            $_SESSION['error'] = $e->getMessage();

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $_SESSION['error'] = 'Terjadi kesalahan saat memperbarui status.';
        }

        header('Location: index.php?page=admin-complaints');
        exit;
    }

}
