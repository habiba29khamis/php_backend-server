<?php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';

// Accept POST car_id
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) $data = $_POST;
if (!isset($data['car_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing car_id']);
    exit;
}
$stmt = $pdo->prepare('DELETE FROM cars WHERE car_id = :id');
$stmt->execute([':id' => $data['car_id']]);
echo json_encode(['message' => 'Car deleted','rows_affected' => $stmt->rowCount()]);
?>