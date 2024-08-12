<?php
session_start();
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $vId = $_POST['id'];
    $vname = $_POST['vname'];
    $shopname = $_POST['shopName'];
    $shoptype = $_POST['ShopType'];
    $address= $_POST['address'];
    $lot = $_POST['lot'];

    // Store booking details in session
    $_SESSION['id'] = $vId;
    $_SESSION['vname'] = $vname;
    $_SESSION['shopname'] = $shopname;
    $_SESSION['shoptype'] = $shoptype;
    $_SESSION['address'] = $address;
    $_SESSION['lot'] = $lot;

    // Check if the lot number already exists
    $stmt = $conn->prepare("SELECT COUNT(*) FROM booking WHERE LOT_NO = ?");
    $stmt->bind_param("s", $lot);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count > 0) {
        // Update existing record
        $stmt = $conn->prepare("UPDATE booking SET VEN_ID = ?, VEN_NAME = ?, SHOP_NAME = ?, SHOP_TYPE = ?, VEN_ADDRESS = ? WHERE LOT_NO = ?");
        $stmt->bind_param("isssss", $vId, $vname, $shopname, $shoptype, $address, $lot);
    }

    if ($stmt->execute()) {
        // Redirect to the payment form
        header("Location: payment.html");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
