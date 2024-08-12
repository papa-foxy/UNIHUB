<?php
include 'conn.php';



$idStaff = $_REQUEST['idStaff'];
$sql= "UPDATE staff SET STAFF_STATUS = 'DISAPPROVED' WHERE STAFF_ID = '$idStaff' ";
$result=$conn->query($sql);

echo json_encode($result);

?>