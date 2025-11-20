<?php
// Vulnerable endpoint (intentionally). DO NOT use in production.
header('Content-Type: application/json; charset=utf-8');
require 'db.php';

if (!isset($_GET['car_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing car_id']);
    exit;
}
// Unsafe concatenation leads to SQL injection vulnerability
$id = $_GET['car_id'];
$sql = "SELECT * FROM cars WHERE car_id = $id";
try {
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll();
    echo json_encode($rows, JSON_PRETTY_PRINT);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Query failed: '.$e->getMessage()]);
}
?>