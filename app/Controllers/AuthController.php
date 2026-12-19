
<?php

class AuthController
{
    /**
     * Memproses login pengguna.
     */
    public static function login(PDO $pdo): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=login');
            exit;
        }

        // Memeriksa token CSRF
        $csrfToken = $_POST['csrf_token'] ?? '';

        if (
            !is_string($csrfToken) ||
            !hash_equals($_SESSION['csrf_token'] ?? '', $csrfToken)
        ) {
            $_SESSION['flash_error'] = 'Permintaan tidak valid. Silakan coba lagi.';
            header('Location: index.php?page=login');
            exit;
        }

        // Mengambil input pengguna
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (
            !is_string($username) ||
            !is_string($password) ||
            trim($username) === '' ||
            $password === ''
        ) {
            $_SESSION['flash_error'] = 'Username dan password wajib diisi.';
            header('Location: index.php?page=login');
            exit;
        }

        $username = trim($username);

        try {
            // Mencari pengguna berdasarkan username
            $query = $pdo->prepare(
                "SELECT id_pengguna, nama, username, password_hash, peran
                 FROM pengguna
                 WHERE username = :username
                 LIMIT 1"
            );

            $query->execute([
                'username' => $username
            ]);

            $user = $query->fetch();

            // Memeriksa password
            if (
                !$user ||
                !password_verify($password, $user['password_hash'])
            ) {
                $_SESSION['flash_error'] = 'Username atau password salah.';
                header('Location: index.php?page=login');
                exit;
            }

            // Memastikan peran pengguna dikenal sistem
            $allowedRoles = [
                'pelanggan',
                'admin',
                'petugas',
                'pemilik'
            ];

            if (!in_array($user['peran'], $allowedRoles, true)) {
                $_SESSION['flash_error'] = 'Peran akun tidak dikenali.';
                header('Location: index.php?page=login');
                exit;
            }

            // Mengganti ID session setelah login berhasil
            session_regenerate_id(true);

            // Menyimpan informasi pengguna ke session
            $_SESSION['user'] = [
                'id_pengguna' => $user['id_pengguna'],
                'nama' => $user['nama'],
                'username' => $user['username'],
                'peran' => $user['peran']
            ];

            // Membuat token CSRF baru
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            // Menentukan dashboard berdasarkan peran pengguna
            $dashboardRoutes = [
                'pelanggan' => 'dashboard-pelanggan',
                'admin' => 'dashboard-admin',
                'petugas' => 'dashboard-petugas',
                'pemilik' => 'dashboard-pemilik'
            ];

            $destination = $dashboardRoutes[$user['peran']];

            header('Location: index.php?page=' . $destination);
            exit;

        } catch (PDOException $e) {
            error_log('Login error: ' . $e->getMessage());

            $_SESSION['flash_error'] = 'Terjadi gangguan pada sistem. Coba lagi nanti.';
            header('Location: index.php?page=login');
            exit;
        }
    }

    /**
     * Mengeluarkan pengguna dari aplikasi.
     */
    public static function logout(): void
    {
        // Menghapus seluruh data session
        $_SESSION = [];

        // Menghapus cookie session
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // Menghancurkan session
        session_destroy();

        // Mengarahkan pengguna kembali ke beranda
        header('Location: index.php?page=home');
        exit;
    }
}
