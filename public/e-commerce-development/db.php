<?php
// NEW CRM database (the Laravel site's database: same values as DB_* in the Laravel .env)
$base_url = "http://localhost:8000";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect("localhost", "root", "deepali1474", "webmingo");
    mysqli_set_charset($conn, "utf8mb4");
} catch (Throwable $e) {
    error_log('e-commerce-development/db.php: ' . $e->getMessage());
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Something went wrong. Please try again.']);
    exit;
}
?>
