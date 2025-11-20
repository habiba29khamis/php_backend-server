<?php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';

// Accept JSON body or form-encoded POST
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    $data = $_POST;
}
$required = ['make','model','year','color','price'];
foreach ($required as $f) {
    if (!isset($data[$f])) {
        http_response_code(400);
        echo json_encode(['error' => "Missing field: $f"]);
        exit;
    }
}
$stmt = $pdo->prepare('INSERT INTO cars (make, model, year, color, price) VALUES (:make, :model, :year, :color, :price)');
$stmt->execute([
    ':make' => $data['make'],
    ':model' => $data['model'],
    ':year' => (int)$data['year'],
    ':color' => $data['color'],
    ':price' => (float)$data['price'],
]);
$id = $pdo->lastInsertId();
http_response_code(201);
echo json_encode(['message' => 'Car created','car_id' => $id]);
?>