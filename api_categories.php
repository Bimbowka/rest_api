<?php
// api_categories.php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
require_once 'db_config.php';

$min_count = isset($_GET['min_count']) ? $_GET['min_count'] : null;

$sql = "SELECT * FROM product_categories WHERE 1=1";
$params = [];
$types = "";

if ($min_count) {
    $sql .= " AND product_count >= ?";
    $params[] = $min_count;
    $types .= "i";
}

$sql .= " ORDER BY percentage DESC";

$stmt = $conn->prepare($sql);

if ($params) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "count" => count($data),
    "data" => $data
]);

$stmt->close();
$conn->close();
?>