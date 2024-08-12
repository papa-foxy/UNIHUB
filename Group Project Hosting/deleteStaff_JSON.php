<?php
include 'conn.php';


$idStaff = $_REQUEST['idStaff'];
$sql= "DELETE FROM staff WHERE STAFF_ID = '$idStaff'";
$result=$conn->query($sql);

echo json_encode($result);

?>