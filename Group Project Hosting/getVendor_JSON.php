<?php
include 'conn.php';

$id = $_REQUEST['id'];
$sql= "SELECT * FROM vendor WHERE VEN_ID = '$id' ";
$result=$conn->query($sql);
$rows = $result->fetch_all(MYSQLI_ASSOC);
echo json_encode($rows);

?>