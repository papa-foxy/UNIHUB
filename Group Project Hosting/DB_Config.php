<?php
class DB_Config {
    private $servername = "localhost";
    private $username = "unihub";
    private $password = "unihub";
    private $dbname = "unihub";

    function getConnection() {
        $conn = new mysqli($this->servername, $this->username, $this->password, $this->dbname);
        //$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        return $conn;
    }

    /*try {
  
        // set the PDO error mode to exception
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      
        // prepare sql and bind parameters
       
        $stmt = $conn->prepare("INSERT INTO fruits (name) VALUES (:name)");
      
        $name = "ADAM";
        $stmt->bindParam(':name', $name);
        $stmt->execute();
      
      } catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
      }*/
}
?>

