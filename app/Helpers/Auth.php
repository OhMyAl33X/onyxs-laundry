
<?php

class Auth
{
    /**
     * Mengambil data pengguna yang sedang login.
     */
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Memastikan pengguna sudah login.
     */
    public static function requireLogin(): void
    {
        if (!self::user()) {
            header('Location: index.php?page=login');
            exit;
        }
    }

    /**
     * Memeriksa apakah pengguna memiliki peran tertentu.
     */
    public static function hasRole(string $role): bool
    {
        $user = self::user();

        return $user !== null && $user['peran'] === $role;
    }

    /**
     * Membatasi halaman berdasarkan peran.
     */
    public static function requireRole(string $role): void
    {
        self::requireLogin();

        if (!self::hasRole($role)) {
            http_response_code(403);
            exit('403 - Kamu tidak memiliki akses ke halaman ini.');
        }
    }
}
