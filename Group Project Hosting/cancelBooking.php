<?php
include 'conn.php';


$lotNo = $_REQUEST['lotno'];
$sql = "UPDATE booking SET VEN_ID=NULL, VEN_NAME=NULL, SHOP_NAME=NULL, SHOP_TYPE=NULL, PAYMENT_DATE=NULL, TOTAL_AMOUNT=NULL, VEN_ADDRESS=NULL WHERE LOT_NO = '$lotNo'";
$result = $conn->query($sql);
echo ($result);
$conn->close();
?>
