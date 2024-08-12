<?php
include 'conn.php';

// Fetch available booking slots
$sql = "SELECT * FROM booking WHERE VEN_ID IS NULL";
$result = $conn->query($sql);
$rows = $result->fetch_all(MYSQLI_ASSOC);
echo json_encode($rows);

?>