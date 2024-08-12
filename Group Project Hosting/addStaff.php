<?php

include 'conn.php';

$Name = $_POST['name'];
$phoneNum = $_POST['phoneNum'];
$address = $_POST['Address'];
$DOB = $_POST['DateOfBirth'];
$Bank = $_POST['bankacc'];

// Use prepared statements to insert data
$stmt = $conn->prepare("INSERT INTO staff (STAFF_NAME, STAFF_DOB, STAFF_PHONENUM, STAFF_ADDRESS, STAFF_ACC) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $Name, $DOB, $phoneNum, $address, $Bank);

if ($stmt->execute()) {
    echo"<script>
            window.location.href = '../Home Page/Homepage.html';
        </script>";
} else {
    echo 'error: ' . $stmt->error;
}

$stmt->close();
$conn->close();
?>
