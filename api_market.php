<?php
// api_market.php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
require_once 'db_config.php';

$region = isset($_GET['region']) ? $_GET['region'] : null;

$sql = "SELECT * FROM market_share WHERE 1=1";
$params = [];
$types = "";

if ($region) {
    $sql .= " AND region = ?";
    $params[] = $region;
    $types .= "s";
}

$sql .= " ORDER BY market_percentage DESC";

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