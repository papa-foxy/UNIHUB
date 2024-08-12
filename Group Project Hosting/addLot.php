<?php
include 'conn.php';


$sql = "SELECT MAX(LOT_NO) AS max FROM booking";
$result = $conn->query($sql);
$rows = $result->fetch_all(MYSQLI_ASSOC);
echo $rows[0]['max'];

$lotNo = $rows[0]['max'] + 1;
$sql = "INSERT INTO booking  (LOT_NO) VALUES ('$lotNo')";
$result = $conn->query($sql);
//echo ($result);
$conn->close();
?>
