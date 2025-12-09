<?php
$host = "fdb1034.awardspace.net";
$user = "4694704_myguests";
$pass = "L(%1fb)E0NYwZ6aN";
$db = "4694704_myguests";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
$conn->close();
?>