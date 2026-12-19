
<?php

class Customer
{
    /**
     * Mengambil seluruh data pelanggan.
     */
    public static function getAll(PDO $pdo): array
    {
        $query = $pdo->prepare(
            "SELECT
                p.id_pengguna,
                p.nama,
                p.username,
                p.peran,
                pl.no_kontak,
                pl.alamat
            FROM pengguna p
            INNER JOIN pelanggan pl
                ON p.id_pengguna = pl.id_pengguna
            WHERE p.peran = 'pelanggan'
            ORDER BY p.nama ASC"
        );

        $query->execute();

        return $query->fetchAll();
    }

    /**
     * Mengambil data pelanggan berdasarkan ID.
     */
    public static function getById(PDO $pdo, string $id): ?array
    {
        $query = $pdo->prepare(
            "SELECT
                p.id_pengguna,
                p.nama,
                p.username,
                p.peran,
                pl.no_kontak,
                pl.alamat
            FROM pengguna p
            INNER JOIN pelanggan pl
                ON p.id_pengguna = pl.id_pengguna
            WHERE p.id_pengguna = :id
              AND p.peran = 'pelanggan'
            LIMIT 1"
        );

        $query->execute(['id' => $id]);

        $customer = $query->fetch();

        return $customer ?: null;
    }

    /**
     * Menambahkan pelanggan baru.
     */
    public static function create(PDO $pdo, array $data): bool
    {
        $pdo->beginTransaction();

        try {
            $id = 'PLG' . bin2hex(random_bytes(6));

            $queryUser = $pdo->prepare(
                "INSERT INTO pengguna
                    (id_pengguna, nama, username, password_hash, peran)
                 VALUES
                    (:id, :nama, :username, :password_hash, 'pelanggan')"
            );

            $queryUser->execute([
                'id' => $id,
                'nama' => $data['nama'],
                'username' => $data['username'],
                'password_hash' => password_hash(
                    $data['password'],
                    PASSWORD_DEFAULT
                )
            ]);

            $queryCustomer = $pdo->prepare(
                "INSERT INTO pelanggan
                    (id_pengguna, no_kontak, alamat)
                 VALUES
                    (:id, :no_kontak, :alamat)"
            );

            $queryCustomer->execute([
                'id' => $id,
                'no_kontak' => $data['no_kontak'],
                'alamat' => $data['alamat']
            ]);

            $pdo->commit();

            return true;

        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Mengubah data pelanggan.
     */
    public static function update(
        PDO $pdo,
        string $id,
        array $data
    ): bool {
        $pdo->beginTransaction();

        try {
            $queryUser = $pdo->prepare(
                "UPDATE pengguna
                 SET nama = :nama,
                     username = :username
                 WHERE id_pengguna = :id
                   AND peran = 'pelanggan'"
            );

            $queryUser->execute([
                'nama' => $data['nama'],
                'username' => $data['username'],
                'id' => $id
            ]);

            $queryCustomer = $pdo->prepare(
                "UPDATE pelanggan
                 SET no_kontak = :no_kontak,
                     alamat = :alamat
                 WHERE id_pengguna = :id"
            );

            $queryCustomer->execute([
                'no_kontak' => $data['no_kontak'],
                'alamat' => $data['alamat'],
                'id' => $id
            ]);

            // Password hanya diubah jika diisi.
            if (!empty($data['password'])) {
                $queryPassword = $pdo->prepare(
                    "UPDATE pengguna
                     SET password_hash = :password_hash
                     WHERE id_pengguna = :id
                       AND peran = 'pelanggan'"
                );

                $queryPassword->execute([
                    'password_hash' => password_hash(
                        $data['password'],
                        PASSWORD_DEFAULT
                    ),
                    'id' => $id
                ]);
            }

            $pdo->commit();

            return true;

        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Menghapus pelanggan jika belum memiliki pesanan.
     */
    public static function delete(PDO $pdo, string $id): bool
    {
        $check = $pdo->prepare(
            "SELECT COUNT(*)
             FROM pesanan
             WHERE id_pelanggan = :id"
        );

        $check->execute(['id' => $id]);

        if ((int) $check->fetchColumn() > 0) {
            return false;
        }

        $pdo->beginTransaction();

        try {
            $queryCustomer = $pdo->prepare(
                "DELETE FROM pelanggan
                 WHERE id_pengguna = :id"
            );

            $queryCustomer->execute(['id' => $id]);

            $queryUser = $pdo->prepare(
                "DELETE FROM pengguna
                 WHERE id_pengguna = :id
                   AND peran = 'pelanggan'"
            );

            $queryUser->execute(['id' => $id]);

            $pdo->commit();

            return $queryUser->rowCount() > 0;

        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
