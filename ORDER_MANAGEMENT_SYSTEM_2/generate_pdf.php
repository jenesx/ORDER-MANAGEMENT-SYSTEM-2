<?php
require_once __DIR__ . '/functions.php';
require_login();
require_once __DIR__ . '/libs/fpdf.php';

$date_start = $_GET['date_start'] ?? null;
$date_end = $_GET['date_end'] ?? null;

$params = [];
$sql = "SELECT o.id, o.created_at, u.username, COALESCE(SUM(oi.price * oi.quantity), 0) AS order_sum
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        LEFT JOIN order_items oi ON oi.order_id = o.id";
$where = "";

if ($date_start) {
    $where .= ($where ? " AND " : " WHERE ") . "o.created_at >= ?";
    $params[] = $date_start . " 00:00:00";
}
if ($date_end) {
    $where .= ($where ? " AND " : " WHERE ") . "o.created_at <= ?";
    $params[] = $date_end . " 23:59:59";
}

$group = " GROUP BY o.id ORDER BY o.created_at DESC";
$stmt = $pdo->prepare($sql . $where . $group);
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalSum = 0;
foreach ($orders as $o) {
    $totalSum += $o['order_sum'];
}

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Nejx Dessert House - Transaction Report', 0, 1, 'C');
$pdf->Ln(4);
$pdf->SetFont('Arial', '', 12);

if ($date_start || $date_end) {
    $pdf->Cell(0, 8, "From: " . ($date_start ?: '-') . " To: " . ($date_end ?: '-'), 0, 1, 'C');
}

$pdf->Ln(6);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(25, 8, 'ID', 1);
$pdf->Cell(50, 8, 'Cashier', 1);
$pdf->Cell(45, 8, 'Total (₱)', 1);
$pdf->Cell(70, 8, 'Date', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 11);
foreach ($orders as $o) {
    $pdf->Cell(25, 8, $o['id'], 1);
    $pdf->Cell(50, 8, $o['username'], 1);
    $pdf->Cell(45, 8, number_format($o['order_sum'], 2), 1, 0, 'R');
    $pdf->Cell(70, 8, $o['created_at'], 1);
    $pdf->Ln();
}

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(75, 8, 'TOTAL', 1);
$pdf->Cell(45, 8, number_format($totalSum, 2), 1, 0, 'R');
$pdf->Cell(70, 8, '', 1);
$pdf->Output('I', 'Transaction_Report.pdf');
exit;
?>
