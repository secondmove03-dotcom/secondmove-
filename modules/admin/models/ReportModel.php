
<?php
/**
 * SECONDMOVE - REPORT MODEL
 *
 * Prompt AI:
 * Buat model laporan penjualan admin berdasarkan transaksi
 * completed, dengan filter bulan, tahun, kategori, dan prepared statement.
 */

class ReportModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getReport(
        ?int $month = null,
        ?int $year = null,
        ?int $categoryId = null
    ): array {
        $conditions = [
            "o.order_status = 'completed'",
            "o.completed_at IS NOT NULL"
        ];

        $params = [];

        if ($month !== null) {
            $conditions[] = "MONTH(o.completed_at) = ?";
            $params[] = $month;
        }

        if ($year !== null) {
            $conditions[] = "YEAR(o.completed_at) = ?";
            $params[] = $year;
        }

        if ($categoryId !== null) {
            $conditions[] = "p.category_id = ?";
            $params[] = $categoryId;
        }

        $where = implode(' AND ', $conditions);

        $sql = "
            SELECT
                c.category_id,
                c.category_name,
                COUNT(DISTINCT o.order_id) AS total_orders,
                COALESCE(SUM(oi.quantity), 0) AS total_sold,
                COALESCE(
                    SUM(oi.quantity * oi.unit_price), 0
                ) AS total_revenue
            FROM orders o
            INNER JOIN order_items oi
                ON oi.order_id = o.order_id
            INNER JOIN products p
                ON p.product_id = oi.product_id
            INNER JOIN categories c
                ON c.category_id = p.category_id
            WHERE {$where}
            GROUP BY c.category_id, c.category_name
            ORDER BY total_revenue DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSummary(array $rows): array
    {
        $summary = [
            'total_orders' => 0,
            'total_sold' => 0,
            'total_revenue' => 0
        ];

        foreach ($rows as $row) {
            $summary['total_orders'] += (int) $row['total_orders'];
            $summary['total_sold'] += (int) $row['total_sold'];
            $summary['total_revenue'] += (float) $row['total_revenue'];
        }

        return $summary;
    }

    public function getCategories(): array
    {
        $stmt = $this->db->query("
            SELECT category_id, category_name
            FROM categories
            ORDER BY category_name ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAvailableYears(): array
    {
        $stmt = $this->db->query("
            SELECT DISTINCT YEAR(completed_at) AS report_year
            FROM orders
            WHERE order_status = 'completed'
              AND completed_at IS NOT NULL
            ORDER BY report_year DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
