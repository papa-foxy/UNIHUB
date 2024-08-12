<?php
include 'conn.php';


$sql = "SELECT MAX(LOT_NO) AS max FROM booking";
$result = $conn->query($sql);
$rows = $result->fetch_all(MYSQLI_ASSOC);
echo $rows[0]['max'];

$lotNo = $rows[0]['max'];
$sql = "DELETE FROM booking  WHERE LOT_NO = '$lotNo'";
$result = $conn->query($sql);
//echo ($result);
$conn->close();
?>
