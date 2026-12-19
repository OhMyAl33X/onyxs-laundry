
<?php

require_once __DIR__ . '/../Models/Report.php';

class ReportController
{
    /**
     * Menampilkan dashboard utama pemilik.
     */
    public static function dashboard(PDO $pdo): void
    {
        $summary = Report::getSummary($pdo);

        $transactions = array_slice(
            Report::getTransactions($pdo),
            0,
            5
        );

        require __DIR__ . '/../../views/owner/dashboard.php';
    }

    /**
     * Menampilkan laporan transaksi pemilik.
     */
    public static function index(PDO $pdo): void
    {
        $tanggalMulai = $_GET['tanggal_mulai'] ?? null;
        $tanggalSelesai = $_GET['tanggal_selesai'] ?? null;

        self::validatePeriod($tanggalMulai, $tanggalSelesai);

        $summary = Report::getSummary($pdo);

        $transactions = Report::getTransactions(
            $pdo,
            $tanggalMulai,
            $tanggalSelesai
        );

        require __DIR__ . '/../../views/owner/reports/index.php';
    }

    /**
     * Menampilkan ringkasan transaksi pemilik.
     */
    public static function summary(PDO $pdo): void
    {
        $summary = Report::getSummary($pdo);

        require __DIR__ . '/../../views/owner/reports/summary.php';
    }

    /**
     * Menampilkan laporan pendapatan pemilik.
     */
    public static function revenue(PDO $pdo): void
    {
        $tanggalMulai = $_GET['tanggal_mulai'] ?? null;
        $tanggalSelesai = $_GET['tanggal_selesai'] ?? null;

        self::validatePeriod($tanggalMulai, $tanggalSelesai);

        $revenue = Report::getRevenue(
            $pdo,
            $tanggalMulai,
            $tanggalSelesai
        );

        require __DIR__ . '/../../views/owner/reports/revenue.php';
    }

    /**
     * Memvalidasi periode tanggal.
     */
    private static function validatePeriod(
        mixed $tanggalMulai,
        mixed $tanggalSelesai
    ): void {

        if (
            ($tanggalMulai !== null && $tanggalMulai !== '' &&
                (!is_string($tanggalMulai) || !self::isValidDate($tanggalMulai))) ||
            ($tanggalSelesai !== null && $tanggalSelesai !== '' &&
                (!is_string($tanggalSelesai) || !self::isValidDate($tanggalSelesai)))
        ) {
            http_response_code(400);
            exit('Format tanggal tidak valid.');
        }

        if (
            $tanggalMulai !== null &&
            $tanggalMulai !== '' &&
            $tanggalSelesai !== null &&
            $tanggalSelesai !== '' &&
            $tanggalMulai > $tanggalSelesai
        ) {
            http_response_code(400);
            exit('Tanggal mulai tidak boleh melebihi tanggal selesai.');
        }
    }

    /**
     * Memeriksa format tanggal YYYY-MM-DD.
     */
    private static function isValidDate(string $date): bool
    {
        $dateObject = DateTime::createFromFormat('!Y-m-d', $date);

        return $dateObject !== false &&
            $dateObject->format('Y-m-d') === $date;
    }

    /**
     * Menampilkan riwayat transaksi pemilik.
     */
    public static function history(PDO $pdo): void
    {
        $tanggalMulai = $_GET['tanggal_mulai'] ?? null;
        $tanggalSelesai = $_GET['tanggal_selesai'] ?? null;

        self::validatePeriod($tanggalMulai, $tanggalSelesai);

        $transactions = Report::getTransactions(
            $pdo,
            $tanggalMulai,
            $tanggalSelesai
        );

        require __DIR__ . '/../../views/owner/reports/history.php';
    }
}
