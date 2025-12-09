<?php
// api_performance.php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
require_once 'db_config.php';

$department = isset($_GET['department']) ? $_GET['department'] : null;
$top = isset($_GET['top']) ? $_GET['top'] : null;

$sql = "SELECT * FROM employee_performance WHERE 1=1";
$params = [];
$types = "";

if ($department) {
    $sql .= " AND department = ?";
    $params[] = $department;
    $types .= "s";
}

$sql .= " ORDER BY performance_percentage DESC";

if ($top) {
    $sql .= " LIMIT ?";
    $params[] = $top;
    $types .= "i";
}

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