
<?php
/**
 * SECONDMOVE - REPORT CONTROLLER
 *
 * Prompt AI:
 * Implementasikan halaman laporan admin dan export CSV berdasarkan
 * transaksi completed, menggunakan filter bulan, tahun, kategori,
 * validasi server-side, dan model laporan.
 */

require_once __DIR__ . '/../models/ReportModel.php';

class ReportController
{
    private PDO $db;
    private ReportModel $reportModel;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->reportModel = new ReportModel($db);
    }

    /** Menampilkan laporan penjualan admin. */
    public function index(): void
    {
        $filters = $this->readFilters($_GET);

        try {
            $categories = $this->reportModel->getCategories();
            $years = $this->reportModel->getAvailableYears();

            $reports = $this->reportModel->getReport(
                $filters['month'],
                $filters['year'],
                $filters['category_id']
            );

            $summary = $this->reportModel->getSummary($reports);
            $error = null;
        } catch (Throwable $exception) {
            error_log('[SecondMove Report] ' . $exception->getMessage());

            $categories = [];
            $years = [];
            $reports = [];

            $summary = [
                'total_orders' => 0,
                'total_sold' => 0,
                'total_revenue' => 0,
            ];

            $error = 'Laporan belum dapat dimuat. Periksa koneksi dan struktur database.';
        }

        $viewPath = __DIR__ . '/../views/reports.php';

        if (!is_file($viewPath) || !is_readable($viewPath)) {
            http_response_code(500);
            exit('Halaman laporan admin tidak ditemukan.');
        }

        require $viewPath;
    }

    /** Mengunduh hasil laporan sesuai filter dalam format CSV. */
    public function exportCsv(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            exit('Metode permintaan tidak diizinkan.');
        }

        $filters = $this->readFilters($_GET);

        try {
            $reports = $this->reportModel->getReport(
                $filters['month'],
                $filters['year'],
                $filters['category_id']
            );
        } catch (Throwable $exception) {
            error_log('[SecondMove Report CSV] ' . $exception->getMessage());

            http_response_code(500);
            exit('Data laporan gagal diekspor.');
        }

        $filename = 'laporan-secondmove-' . date('Ymd-His') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');

        $output = fopen('php://output', 'wb');

        if ($output === false) {
            http_response_code(500);
            exit('File ekspor tidak dapat dibuat.');
        }

        // BOM UTF-8 agar karakter Indonesia terbaca dengan baik di Excel.
        fwrite($output, "\xEF\xBB\xBF");

        fputcsv(
            $output,
            [
                'Kategori',
                'Total Pesanan',
                'Jumlah Produk Terjual',
                'Total Pendapatan'
            ],
            ';'
        );

        foreach ($reports as $row) {
            fputcsv(
                $output,
                [
                    $row['category_name'],
                    (int) $row['total_orders'],
                    (int) $row['total_sold'],
                    number_format((float) $row['total_revenue'], 2, ',', ''),
                ],
                ';'
            );
        }

        fclose($output);
        exit;
    }

    /** Validasi dan normalisasi parameter filter dari URL. */
    private function readFilters(array $source): array
    {
        $month = filter_var(
            $source['month'] ?? null,
            FILTER_VALIDATE_INT
        );

        $year = filter_var(
            $source['year'] ?? null,
            FILTER_VALIDATE_INT
        );

        $categoryId = filter_var(
            $source['category_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($month === false || $month < 1 || $month > 12) {
            $month = null;
        }

        $currentYear = (int) date('Y');

        if ($year === false || $year < 2000 || $year > $currentYear + 1) {
            $year = null;
        }

        if ($categoryId === false || $categoryId < 1) {
            $categoryId = null;
        }

        return [
            'month' => $month ?: null,
            'year' => $year ?: null,
            'category_id' => $categoryId ?: null,
        ];
    }
}
