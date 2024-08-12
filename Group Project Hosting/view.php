<?php 
// Connection to database 
include '../conn.php';
$query = "SELECT * FROM staff ORDER BY STAFF_ID ASC";
$result = mysqli_query($conn, $query) or die("Query failed");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff List</title>
    <link rel="stylesheet" href="view.css">
</head>
<body>
    <div class="background">
        <img src="backgroundStall.png" alt="backgroundStall" class="backgroundStall">
    </div>
    <header>
        <img src="logoUNIHUB.png" alt="Logo" class="logo">
        <nav>
            <ul class="nav-menu">
                <li><a href="../index.html">Homepage</a></li>
                <li><a href="#">Help and Services</a></li>
            </ul>
        </nav>
    </header>
    <div class="table-container">
        <table class="staff-table">
            <thead>
                <tr>
                    <th>Staff ID</th>
                    <th>Staff Name</th>
                    <th>Staff Date of Birth</th>
                    <th>Staff Phone Number</th>
                    <th>Staff Address</th>
                    <th>Staff Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row = mysqli_fetch_array($result)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['STAFF_ID']); ?></td>
                        <td><?php echo htmlspecialchars($row['STAFF_NAME']); ?></td>
                        <td><?php echo htmlspecialchars($row['STAFF_DOB']); ?></td>
                        <td><?php echo htmlspecialchars($row['STAFF_PHONENUM']); ?></td>
                        <td><?php echo htmlspecialchars($row['STAFF_ADDRESS']); ?></td>
                        <td><?php echo htmlspecialchars($row['STAFF_STATUS']); ?></td>
                    </tr>
                <?php 
                } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
