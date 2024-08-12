<?php
session_start();
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $lot = $_SESSION['lot'];
    $vname = $_SESSION['vname'];
    $shopname = $_SESSION['shopname'];
    $shoptype = $_SESSION['shoptype'];
    $address = $_SESSION['address'];

    $paydate = $_POST['paydate']; // No need to use mysqli_real_escape_string with prepared statements
    $totalAmount = 100; // Fixed total amount

    // Use prepared statements to insert data
    $stmt = $conn->prepare("UPDATE booking SET PAYMENT_DATE = ?, TOTAL_AMOUNT = ? WHERE LOT_NO = ?");
    $stmt->bind_param("sis",$paydate, $totalAmount, $lot );

    if ($stmt->execute()) {
        // Redirect to index.html upon success
        header("Location: ../Home Page/Homepage.html");
        echo "<script>alert('Payment Successful...')</script>";
        //echo 'success';
       // exit();
    } else {
        echo 'Error: ' . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
