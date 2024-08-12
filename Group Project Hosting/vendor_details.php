<?php
include 'conn.php';

$vendor_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($vendor_id === 0) {
    die("No vendor ID provided");
}

$sql = "SELECT * FROM booking WHERE VEN_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("No vendor found with this ID");
}

$vendor = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Details - <?php echo htmlspecialchars($vendor['SHOP_NAME']); ?></title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #dbd8e3;
        }
        .main-menu-box {
            background-color: #2a2438;
            color: white;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo-and-search {
            display: flex;
            align-items: center;
        }
        .logo-picture {
            width: 50px;
            height: 50px;
            margin-right: 10px;
        }
        .unihub-name {
            font-size: 24px;
            margin: 0;
        }
        .button-box {
            display: flex;
            align-items: center;
        }
        .menu-button {
            background-color: #dbd8e3;
            font-weight: bold;
            color: #2a2438;
            border: none;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin-left: 10px;
            cursor: pointer;
        }
        .vendor-details {
            background-color: white;
            padding: 20px;
            margin: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .vendor-details h2 {
            color: #333;
            margin-top: 0;
        }
        .vendor-details p {
            margin: 10px 0;
        }
        .vendor-details strong {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="main-menu-box">
        <div class="logo-and-search">
            <img src="unihub-logo.png" alt="Logo" class="logo-picture">
            <h1 class="unihub-name">UNIHUB</h1>
        </div>
        <div class="button-box">
            <button class="menu-button home-button" onclick="location.href='Homepage.html'">Home</button>
        </div>
    </div>

    <div class="vendor-details">
        <h2><?php echo htmlspecialchars($vendor['SHOP_NAME']); ?></h2>
        <p><strong>Vendor Name:</strong> <?php echo htmlspecialchars($vendor['VEN_NAME']); ?></p>
        <p><strong>Shop Type:</strong> <?php echo htmlspecialchars($vendor['SHOP_TYPE']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($vendor['VEN_ADDRESS']); ?></p>
        <p><strong>Lot Number:</strong> <?php echo htmlspecialchars($vendor['LOT_NO']); ?></p>
    </div>
</body>
</html>
