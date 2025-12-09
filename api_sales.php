<?php
// api_sales.php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
require_once 'db_config.php';

$product = isset($_GET['product']) ? $_GET['product'] : null;
$year = isset($_GET['year']) ? $_GET['year'] : null;

$sql = "SELECT * FROM monthly_sales WHERE 1=1";
$params = [];
$types = "";

if ($product) {
    $sql .= " AND product = ?";
    $params[] = $product;
    $types .= "s";
}

if ($year) {
    $sql .= " AND year = ?";
    $params[] = $year;
    $types .= "i";
}

$sql .= " ORDER BY id";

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