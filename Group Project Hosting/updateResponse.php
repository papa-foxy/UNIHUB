<?php
    include 'conn.php';

    $id_inq = $_REQUEST['id_inq'];
    $submit = $_REQUEST['submit'];

    if($submit == "reply"){
        $response = $_REQUEST['reply'];
        $sql = "UPDATE inquiries SET RESPONSE='$response' WHERE INQ_ID='$id_inq'";
        $result = $conn->query($sql);

        header ('location: updateResponse.html');
    }

    $sql = "SELECT * FROM inquiries WHERE INQ_ID='$id_inq'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Response</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #2A2438;
            margin: 0;
            padding: 0;
            background-image: url('../Interface Image/background.jpeg');
            background-size: cover;
            background-position: center;
        }

        .navbar {
            background-color: #DBD8E3;
            padding: 10px 0;
            box-shadow: 0px 0px 20px #2A2438;
        }

        .navbar nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 80%;
            margin: 0 auto;
        }

        .navbar nav img {
            height: 100px;
            margin-right: 10px;
        }

        .navbar nav h1 {
            color: #2A2438;
            font-size: 30px;
            font-family: -apple-system, system-ui, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            font-weight: bold;
        }

        .navbar nav a {
            text-decoration: none;
            color: #DBD8E3;
            background-color: #352F44;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            margin-left: 20px;
        }

        .navbar nav a:hover {
            background-color: #2A2438;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            background-color: #FFF;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden; /* Ensures the rounded corners */
        }

        table th, table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            color: #2A2438;
        }

        table th {
            background-color: #352F44;
            color: #DBD8E3;
            text-transform: uppercase;
            font-size: 14px;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        input[type="text"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #352F44;
            color: #DBD8E3;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 20px;
        }

        input[type="submit"]:hover {
            background-color: #2A2438;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <div class="navbar">
        <nav>
            <img src="../Interface Image/unihub-logo.png" alt="UniHub Logo">
            <h1>UPDATE RESPONSE</h1>
            <div>
                <a href="../Organization Page/CSC264_Organizer_Profile_Module_1.html">PROFILE</a>
                <a href="logout.php?org_id=<?php echo htmlspecialchars($org_id); ?>">LOGOUT</a>
            </div>
        </nav>
    </div>

    <!-- Main Container -->
    <div class="container">
        <h2>Update Inquiry Response</h2>
        <form action="updateResponse.php">
            <input type="hidden" name="id_inq" value="<?php echo $row['INQ_ID']; ?>">
            <table>
                <tr>
                    <th>QUESTION</th>
                    <th>REPLY</th>
                </tr>
                <tr>
                    <td><?php echo $row['INQUIRY']; ?></td>
                    <td><input type="text" name="reply" id="reply"></td>
                </tr>
            </table>
            <input type="submit" value="reply" name="submit">
        </form>
    </div>
</body>
</html>
