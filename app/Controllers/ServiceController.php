<?php

class ServiceController
{
    public static function index(PDO $pdo): array
    {
        $stmt = $pdo->query(
            "SELECT * FROM layanan ORDER BY nama ASC"
        );

        return $stmt->fetchAll();
    }

    public static function store(PDO $pdo): void
    {
        self::validateCsrf();

        $nama = trim($_POST['nama'] ?? '');
        $harga = $_POST['harga'] ?? '';
        $durasi = $_POST['durasi_standar'] ?? '';
        $satuan = trim($_POST['satuan'] ?? '');

        if (
            $nama === '' ||
            $satuan === '' ||
            !is_numeric($harga) ||
            !is_numeric($durasi) ||
            (float) $harga < 0 ||
            (int) $durasi <= 0 ||
            (float) $durasi != (int) $durasi ||
            strlen($satuan) > 10
        ) {
            $_SESSION['service_error'] = 'Data layanan tidak valid. Periksa kembali semua kolom.';
            header('Location: index.php?page=layanan');
            exit;
        }

        $id = 'LYN' . strtoupper(bin2hex(random_bytes(5)));

        $stmt = $pdo->prepare(
            "INSERT INTO layanan
            (id_layanan, nama, harga, durasi_standar, satuan, aktif)
            VALUES
            (:id, :nama, :harga, :durasi, :satuan, 1)"
        );

        $stmt->execute([
            ':id' => $id,
            ':nama' => $nama,
            ':harga' => $harga,
            ':durasi' => $durasi,
            ':satuan' => $satuan
        ]);

        $_SESSION['service_success'] = 'Layanan berhasil ditambahkan.';
        header('Location: index.php?page=layanan');
        exit;
    }

    public static function update(PDO $pdo): void
    {
        self::validateCsrf();

        $id = $_POST['id_layanan'] ?? '';
        $nama = trim($_POST['nama'] ?? '');
        $harga = $_POST['harga'] ?? '';
        $durasi = $_POST['durasi_standar'] ?? '';
        $satuan = trim($_POST['satuan'] ?? '');

        if (
            !is_string($id) ||
            $id === '' ||
            $nama === '' ||
            $satuan === '' ||
            !is_numeric($harga) ||
            !is_numeric($durasi) ||
            (float) $harga < 0 ||
            (int) $durasi <= 0 ||
            (float) $durasi != (int) $durasi ||
            strlen($satuan) > 10
        ) {
            $_SESSION['service_error'] = 'Data perubahan layanan tidak valid.';
            header('Location: index.php?page=layanan');
            exit;
        }

        $stmt = $pdo->prepare(
            "UPDATE layanan
             SET nama = :nama,
                 harga = :harga,
                 durasi_standar = :durasi,
                 satuan = :satuan
             WHERE id_layanan = :id"
        );

        $stmt->execute([
            ':nama' => $nama,
            ':harga' => $harga,
            ':durasi' => $durasi,
            ':satuan' => $satuan,
            ':id' => $id
        ]);

        $_SESSION['service_success'] = 'Layanan berhasil diperbarui.';
        header('Location: index.php?page=layanan');
        exit;
    }

    public static function toggle(PDO $pdo): void
    {
        self::validateCsrf();

        $id = $_POST['id_layanan'] ?? '';

        if (!is_string($id) || $id === '') {
            $_SESSION['service_error'] = 'ID layanan tidak valid.';
            header('Location: index.php?page=layanan');
            exit;
        }

        $stmt = $pdo->prepare(
            "UPDATE layanan
             SET aktif = NOT aktif
             WHERE id_layanan = :id"
        );

        $stmt->execute([':id' => $id]);

        if ($stmt->rowCount() === 0) {
            $_SESSION['service_error'] = 'Layanan tidak ditemukan atau statusnya tidak berubah.';
        } else {
            $_SESSION['service_success'] = 'Status layanan berhasil diubah.';
        }

        header('Location: index.php?page=layanan');
        exit;
    }

    private static function validateCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'] ?? '', $token)
        ) {
            http_response_code(403);
            exit('Permintaan tidak valid. Silakan muat ulang halaman.');
        }
    }
}