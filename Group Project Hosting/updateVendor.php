<?php
include 'conn.php';

$id_vendor = $_REQUEST['id_vendor'];
$submit = $_REQUEST['submit'];



if($submit == "Cancel" || $submit == "Update"){
    if($submit == "Update"){
        $name = $_REQUEST['name'];
        $phoneNum = $_REQUEST['phoneNum'];
        $businessType = $_REQUEST['businessType'];
        $address = $_REQUEST['address'];
        $sql = "UPDATE vendor SET VEN_NAME='$name', VEN_PHONENUM='$phoneNum', VEN_BUSINESS_TYPE='$businessType', 
        VEN_ADDRESS='$address' WHERE VEN_ID='$id_vendor'";
        $result=$conn->query($sql);
    }
    header('Location: CSC264_Vendor_Profile_Module_1.html?id=' . $id_vendor);
}else{
    $sql = "SELECT * FROM vendor WHERE VEN_ID='$id_vendor'";
    $result=$conn->query($sql);
    $row=$result->fetch_assoc();
}
?>

<html>
  <head>
  <style>
 body {
    background-image: url(WhatsApp\ Image\ 2024-06-29\ at\ 22.37.42.jpeg);
  }

input[type=text]{
  width: 100%;
  padding: 12px 20px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
}

input[type=submit] {
  width: 100%;
  background-color: #5c5470;
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

input[type=submit]:hover {
  background-color: #dbd8e3;
}

div {
  border-radius: 5px;
  background-color: #f2f2f2;
  padding: 20px;
}
</style>
</head>

  <body>
    <h2 style="color:#5c5470;background-color:#dbd8e3" >UPDATE USER</h2>

  <div>
  <form action="updateVendor.php">
    <input type="hidden" name="id_vendor" value="<?php echo $row['VEN_ID']; ?>" >

    <label>Name</label>
    <td><input type="text" name="name" id="name" value="<?php echo $row['VEN_NAME']; ?>" ></td>

    <label>Phone Number</label>
    <td><input type="text" name="phoneNum" id="phoneNum" value="<?php echo $row['VEN_PHONENUM']; ?>" ></td>

    <label>Business Type</label>
    <td><input type="text" name="businessType" id="businessType" value="<?php echo $row['VEN_BUSINESS_TYPE']; ?>" ></td>
    
    <label>Address</label>
    <td><input type="text" name="address" id="address" value="<?php echo $row['VEN_ADDRESS']; ?>" ></td>
   
    <input type="submit" value="Update" name="submit"> <input type="submit" value="Cancel" name="submit">
  </form>
  </div>  
 
</body>
</html>