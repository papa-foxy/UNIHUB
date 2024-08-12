<?php 
// Connection to database 
include 'conn.php';
//include 'C:/xampp/htdocs/dashboard/Projects 264/conn_db.php';
if (isset($_GET['ven_id'])) {
    $ven_id = intval($_GET['ven_id']); // Ensure ven_id is treated as an integer
} else {
    // Handle the case where ven_id is not provided
    die("ven_id is missing from the URL.");
} 
?>  
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Help Services</title>
    <style>
        body {
        font-family: Arial, sans-serif;
        background-image: url('../Interface Image/background.jpeg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        color: #ffffff;
        margin: 0;
        padding: 0;
        }
        .navbar {
            box-shadow: 0px 0px 20px #2a2438;
            background-color: #DBD8E3; 
            padding: 10px 0;
            position: relative;
        }
        .navbar nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 80%;
            margin: 0 auto;
        }
        .navbar a {
            text-decoration: none;
            color: #DBD8E3;
            background-color: #352F44;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .navbar.a:hover{
            background-color: #2A2438;
        }
        .container {
            width: 80%;
            margin: 0 auto;
            margin-top: 20px; /* Adjust margin-top for spacing below navbar */
        }
        header h1 {
            font-size: 24px;
            color: #352F44; /* Dark purple color */
        }
        .content {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .qna-section {
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 20px;
            width: 45%;
            text-align: center;
            background-color: #ffffff;
            color: #000;
        }
        .qna-section h2 {
            font-size: 28px;
            margin-bottom: 20px;
            position: relative;
        }
        .qna-section h2::after {
            content: "";
            width: 50px;
            height: 4px;
            background-color: #28a745;
            display: block;
            margin: 10px auto 0;
        }
        .qna-section p {
            font-size: 18px;
            margin-top: 20px;
        }
        .feedback-section {
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 20px;
            width: 45%;
            text-align: center;
            background-color: #ffffff;
            color: #000;
        }
        .feedback-section h3 {
            margin: 10px 0;
        }
        .feedback-section button {
            margin-top: 10px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            border-radius: 4px;
            background-color: #28a745;
            color: #fff;
        }
        .feedback-section input, .feedback-section textarea {
            display: block;
            width: 80%;
            margin: 10px auto;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .response-section {
            margin-top: 20px;
            background-color: #ffffff;
            color: #000;
            padding: 20px;
            border-radius: 10px;
        }
        .response {
            border-bottom: 1px solid #ccc;
            padding: 10px 0;
        }
        .response-section table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 10px; 
            overflow: hidden;
        }
        .response-section table th,
        .response-section table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            color: #000; 
        }
        .response-section table th {
            background-color: #28a745;
            color: #fff;
            text-transform: uppercase;
            font-size: 14px;
        }
        .response-section table td {
            font-size: 14px;
            vertical-align: middle;
        }
        .response-section table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .response-section table tr:hover {
            background-color: #f1f1f1;
        }
    </style>



</head>
<body>
    <!-- Navigation Bar -->
    <div class="navbar">
        <nav>
        <img src="../Interface Image/unihub-logo.png" alt="UniHub Logo" style="height: 100px; margin-right: 10px;">
            <h1 style="color:#352F44;">VENDOR HELP SERVICES</h1>
            <div>
                <a href="../Vendor Page/CSC264_Vendor_Profile_Module_1.html">Profile</a>
                <a href="../Booking Lot/booking-form.html">Booking</a>
            </div>  
        </nav>
    </div>
    
    <div class="container">
        <div class="content">
            <div class="qna-section">
                <h2>FAQ PAGE</h2>
                <p>All the questions will be answered here by the organizer</p>
            </div>
            <div class="feedback-section">
    <h3>Inquiries (direct to the organizer)</h3>
    <p>Ask, and we'll answer right away!</p>
    <form action="addComment.php" method="POST">
        <input type="text" name="inquiry" placeholder="Your Inquiry" required>
        <input type="hidden" name="ven_id" value="<?php echo htmlspecialchars($ven_id); ?>">
        <button type="submit">Submit</button>
    </form>
</div>

        </div>
        
        <div class="response-section">
            <h3>Organizer's Responses</h3>
            <?php


$sql = "SELECT inquiry, response FROM inquiries";
$result = $conn->query($sql);   

// Check if there are any rows returned
if ($result->num_rows > 0) {
    // Output data as an HTML table
    echo "<table border='1'>
            <tr>
                <th>Inquiries</th>
                <th>Responses</th>
            </tr>";

    // Output data of each row
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".htmlspecialchars($row["inquiry"])."</td>
                <td>".htmlspecialchars($row["response"])."</td>
            </tr>";
    }
    echo "</table>";
} else {
    echo "0 results"; // Displayed if no rows are returned
}

$conn->close();
?>


        </div>
    </div>
</body>
</html>

