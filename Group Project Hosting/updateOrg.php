<?php
include 'conn.php';

$id_organizer = $_REQUEST['id_organizer'];
$submit = $_REQUEST['submit'];



if($submit == "Cancel" || $submit == "Update"){
    if($submit == "Update"){
        $name = $_REQUEST['name'];
        $phoneNum = $_REQUEST['phoneNum'];
        $address = $_REQUEST['address'];
        $sql = "UPDATE organizer SET ORG_NAME='$name', ORG_PHONENUM='$phoneNum', ORG_ADDRESS='$address' WHERE ORG_ID='$id_organizer'";
        $result=$conn->query($sql);
    }

    header('Location: CSC264_Organizer_Profile_Module_1.html?id_Organizer=' . $id_organizer);
}else{
    $sql = "SELECT * FROM organizer WHERE ORG_ID='$id_organizer'";
    $result=$conn->query($sql);
    $row=$result->fetch_assoc();
}
?>

<html>
  <head>
  <style>
 body {
    background-image: url('../Interface Image/background.jpeg');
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
    <h2 style="color:#5c5470;background-color:transparent;margin : 10px;font-size: 50px;" >UPDATE ORGANIZER</h2>   
  <div>
  <form action="updateOrg.php">
    <input type="hidden" name="id_organizer" value="<?php echo $row['ORG_ID']; ?>" >

    <label>Name</label>
    <td><input type="text" name="name" id="name" value="<?php echo $row['ORG_NAME']; ?>" ></td>

    <label>Phone Number</label>
    <td><input type="text" name="phoneNum" id="phoneNum" value="<?php echo $row['ORG_PHONENUM']; ?>" ></td>
    
    <label>Address</label>
    <td><input type="text" name="address" id="address" value="<?php echo $row['ORG_ADDRESS']; ?>" ></td>
   
    <input type="submit" value="Update" name="submit"> <input type="submit" value="Cancel" name="submit">
  </form>
  </div>  

</body>
</html>