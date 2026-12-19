
<?php

class CustomerService
{
    /**
     * Mengambil semua layanan yang masih aktif.
     */
    public static function getActiveServices(PDO $pdo): array
    {
        $query = $pdo->prepare(
            "SELECT
                id_layanan,
                nama,
                harga,
                durasi_standar,
                satuan
            FROM layanan
            WHERE aktif = 1
            ORDER BY nama ASC"
        );

        $query->execute();

        return $query->fetchAll();
    }

    /**
     * Mengambil detail satu layanan aktif.
     */
    public static function getById(PDO $pdo, string $id): ?array
    {
        $query = $pdo->prepare(
            "SELECT
                id_layanan,
                nama,
                harga,
                durasi_standar,
                satuan
            FROM layanan
            WHERE id_layanan = :id
              AND aktif = 1
            LIMIT 1"
        );

        $query->execute(['id' => $id]);

        $service = $query->fetch();

        return $service ?: null;
    }
}
