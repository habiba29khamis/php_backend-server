<?php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';

// Accept JSON or form-encoded POST. Expect car_id plus fields to update.
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    $data = $_POST;
}
if (!isset($data['car_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing car_id']);
    exit;
}
$id = $data['car_id'];
// Build dynamic update with only allowed fields
$allowed = ['make','model','year','color','price'];
$fields = [];
$params = [':id' => $id];
foreach ($allowed as $f) {
    if (isset($data[$f])) {
        $fields[] = "$f = :$f";
        $params[":$f"] = $data[$f];
    }
}
if (empty($fields)) {
    echo json_encode(['message' => 'Nothing to update']);
    exit;
}
$sql = 'UPDATE cars SET ' . implode(', ', $fields) . ' WHERE car_id = :id';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
echo json_encode(['message' => 'Car updated','rows_affected' => $stmt->rowCount()]);
?>