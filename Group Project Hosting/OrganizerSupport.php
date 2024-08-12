<?php 
// Connection to database 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'conn.php';

// Get org_id from URL
$ORG_ID = isset($_GET['ORG_ID']) ? intval($_GET['ORG_ID'] ): null;

// Check if form is submitted for updating data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data and sanitize it
    $inq_id = intval($_POST['INQ_ID']);
    $response = trim($_POST['RESPONSE']);

    // Update query using prepared statements to prevent SQL injection
    $stmt = $conn->prepare("UPDATE inquiries SET RESPONSE=? WHERE id=?");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("si", $response, $inq_id);

    if ($stmt->execute()) {
        echo "Record updated successfully";
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    $stmt->close();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizer Support</title>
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
        .navbar nav img {
             height: 40px; /* Adjust height as needed */
                margin-right: 10px; /* Adjust margin as needed */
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
        .container {
            width: 80%;
            margin: 0 auto;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }
        header h1 {
            font-size: 24px;
        }
        nav {
            margin-top: 10px;
        }
        nav a {
            margin-left: 10px;
            text-decoration: none;
            padding: 8px 16px;
            color: #000;
        }
        .navbar.a:hover{
            background-color: #2A2438;
        }
        .support-section {
            margin-top: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 20px;
            background-color: #ffffff;
            color: #000;
        }
        .support-item {
            display: flex;
            justify-content: space-between;
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
        .vendor-info {
            width: 45%;
        }
        .vendor-info p {
            margin: 10px 0;
        }
        .comment-section {
            width: 45%;
        }
        .comment-section p {
            margin: 10px 0;
        }
        .actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }
        .actions button {
            margin-left: 10px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #28a745;
            color: #fff;
        }
        .actions button.dismiss {
            background-color: #dc3545;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #352F44;
            color: #ffffff; /* Default text color */
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            color: #000; /* Black text color */
        }
        table th {
            background-color: #28a745;
            color: #fff;
            text-transform: uppercase;
            font-size: 14px;
        }
        table td {
            font-size: 14px;
            vertical-align: middle;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        table tr:hover {
            background-color: #f1f1f1;
        }
        .edit-form textarea {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
            resize: vertical;
        }
        .edit-form button {
            padding: 8px 16px;
            font-size: 14px;
            cursor: pointer;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
        }
        .edit-form button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
        
    <!-- White Navigation Bar -->
    <div class="navbar">
        <nav>
            <img src="../Interface Image/unihub-logo.png" alt="UniHub Logo" style="height: 100px; margin-right: 10px;">
            <h1 style="color:#352F44;">ORGANIZER SUPPORT</h1>
            <div>
                <a href="../Home Page/Homepage.html">HOMEPAGE</a>
                <a href="../Booking Lot/booking-form.html">BOOKING</a>
                <a href="logout.php?ORG_ID=<?php echo htmlspecialchars($org_id); ?>">LOGOUT</a>
            </div>
        </nav>
    </div>
    
    <div class="container">
  <?php
        // SQL query to select data from your 'vendor' table
        $sql = "SELECT vendor.VEN_ID, vendor.VEN_NAME, vendor.VEN_EMAIL, inquiries.id, inquiries.inquiry, inquiries.response, inquiries.created_at
                FROM vendor
                INNER JOIN inquiries ON vendor.VEN_ID = inquiries.id";
        $result = $conn->query($sql);

        // Check if there are any rows returned
        if ($result->num_rows > 0) {
            // Output data as a HTML table
            echo "<table>
                    <tr>
                        <th>Ven ID</th>
                        <th>Ven Name</th>
                        <th>Ven Email</th>
                        <th>Inquiry</th>
                        <th>Response</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>";

            // Output data of each row
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row["VEN_ID"]."</td>
                        <td>".$row["VEN_NAME"]."</td>
                        <td>".$row["VEN_EMAIL"]."</td>
                        <td>".$row["inquiry"]."</td>
                        <td><div>".$row["response"]."</div></td>
                        <td>".$row["created_at"]."</td>
                        <td class='edit-form'>
                            <form method='post'>
                                <input type='hidden' name='ven_id' value='".$row["VEN_ID"]."'>
                                <textarea name='response' rows='4'>".$row["response"]."</textarea><br>
                                <button type='submit'>Update</button>
                            </form>
                        </td>
                    </tr>";
            }
            echo "</table>";
        } else {
            echo "0 results"; // Displayed if no rows are returned
        }

        $conn->close();
        ?>
</body>
</html>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>

<script>
    
    const app = Vue.createApp({
        data() {
            return {
                message: "Hello World!",
                showMenu: true,
                showStaff: false,
                showVendor: false,
                staffList: [],
                organizer: [],
                vendorList: [],
                lotList: [],
            }
        },
        methods: {
            approve(id){
                console.log(id);
                var url = 'approveStaff_JSON.php?idStaff=' + id;
                fetch(url)
                .then(x => x.text())
                .then(y => {console.log(y);this.getStaff()});
            },
            disapprove(id){
                console.log(id);
                var url = 'disapproveStaff_JSON.php?idStaff=' + id;
                fetch(url)
                .then(x => x.text())
                .then(y => {console.log(y);this.getStaff()});
            },
            reset(id){
                console.log(id);
                var url = 'pendingStaff_JSON.php?idStaff=' + id;
                fetch(url)
                .then(x => x.text())
                .then(y => {console.log(y);this.getStaff()});
            },
            deleteStaff(id){
                console.log(id);
                var url = 'deleteStaff_JSON.php?idStaff=' + id;
                fetch(url)
                .then(x => x.json())
                .then(y => {console.log(y);this.getStaff()});
            },
            /*assignVendor(id){
                console.log(id);
            },*/
            getStaff(){
                var url = 'listStaff_JSON.php';
                fetch(url)
                .then(x => x.json())
                .then(y => {console.log(y); this.staffList = y;});
            },
            getOrganizer(id){
                console.log(id);
                var url = 'getOrg_JSON.php?id=' + id;
                fetch(url)
                .then(x => x.json())
                .then(y => {console.log(y); this.organizer = y[0];});
            },
            getVendor(){
                var url = 'listVendor_JSON.php';
                fetch(url)
                .then(x => x.json())
                .then(y => {console.log(y); this.vendorList = y;});
            },
            getLotList(){
                var url = 'listBookingAll_JSON.php';
                fetch(url)
                .then(x => x.json())
                .then(y => {console.log(y); this.lotList = y;});
            },
            logout(){
                    sessionStorage.removeItem("session");
                    location.href = 'LoginSignUp_module_final.php';
            },
            addLot(){
                var url = 'addLot.php';
                fetch(url)
                .then(x => x.text())
                .then(y => {console.log(y); this.getLotList()});
            },
            removeLot(){
                var url = 'removeLot.php';
                fetch(url)
                .then(x => x.text())
                .then(y => {console.log(y); this.getLotList()});
            },
            cancelBooking(lotno){
                var url = 'cancelBooking.php?lotno=' + lotno;
                fetch(url)
                .then(x => x.text())
                .then(y => {console.log(y); this.getLotList()});
            },
            helpOrg(id){
                location.href = '../Organizer Support/OrganizerSupport.php?ORG_ID=' + id;
            },
        },
        mounted(){
            this.getStaff();
            this.getVendor();
            const queryString = window.location.search;
            console.log(queryString);
            const urlParams = new URLSearchParams(queryString);
            
            /*var lot= urlParams.get('lot');
            console.log(lot);
            if(lot!=null){//redirect from assignVendorLot.php
                this.showMenu=false;this.showStaff=false;this.showVendor=true;
            }*/
            

            console.log(sessionStorage.getItem("session"));
                if(sessionStorage.getItem("session")==null||sessionStorage.getItem("session").toString()=='null'){
                    var session= urlParams.get('session');
                    sessionStorage.setItem('session',session);
                }
                console.log(sessionStorage.getItem("session"));
                var url = 'checkSessionOrg.php?session=' + sessionStorage.getItem("session");
                fetch(url)
                .then(x => x.text())
                .then(y => {console.log(y);
                            if(y=='0'){
                                //location.href = 'LoginSignUp_module_final.php';
                                console.log('fail');
                            }else{
                                var id = y;
                                this.getOrganizer(id);
                                this.getLotList();
                            }
                });
        }
    })

    app.mount('#myApp');
</script>