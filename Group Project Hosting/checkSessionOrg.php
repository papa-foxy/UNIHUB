<?php
include 'conn.php';


$session = $_REQUEST['session'];

$sql= "SELECT ORG_ID FROM organizer WHERE ORG_PASSWORD = ?  ";
//echo $sql;
if ($stmt = $conn->prepare($sql)) {
    // Bind the parameters
    $stmt->bind_param('s', $session); // 's' stands for string

    // Execute the query
    $stmt->execute();

    $stmt->store_result();
    //echo $session;
    // Check if any row is returned
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id);
        $stmt->fetch();
        echo $id;
    }else{
        echo 0;
    }
}

?>