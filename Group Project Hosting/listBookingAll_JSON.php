<?php
include 'conn.php';



$sql= "SELECT * FROM booking";
$result=$conn->query($sql);
$rows = $result->fetch_all(MYSQLI_ASSOC);
echo json_encode($rows);

?>