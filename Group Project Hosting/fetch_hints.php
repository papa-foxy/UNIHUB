<?php
include 'conn.php';

header('Content-Type: application/json');

if (isset($_GET['query'])) {
    $query = $_GET['query'];
    
    $sql = "SELECT DISTINCT VEN_ID, VEN_NAME, SHOP_NAME, SHOP_TYPE, VEN_ADDRESS 
            FROM booking 
            WHERE VEN_NAME LIKE ? 
               OR SHOP_NAME LIKE ? 
               OR SHOP_TYPE LIKE ? 
               OR VEN_ADDRESS LIKE ?
            LIMIT 5";
    
    if ($stmt = $conn->prepare($sql)) {
        $searchTerm = "%" . $query . "%";
        $stmt->bind_param('ssss', $searchTerm, $searchTerm, $searchTerm, $searchTerm);
        
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            $hints = [];
            
            while ($row = $result->fetch_assoc()) {
                $hints[] = [
                    'VEN_ID' => $row['VEN_ID'],
                    'VEN_NAME' => $row['VEN_NAME'],
                    'SHOP_NAME' => $row['SHOP_NAME'],
                    'SHOP_TYPE' => $row['SHOP_TYPE'],
                    'VEN_ADDRESS' => $row['VEN_ADDRESS']
                ];
            }
            
            echo json_encode($hints);
        } else {
            echo json_encode(['error' => 'Failed to execute query']);
        }
        
        $stmt->close();
    } else {
        echo json_encode(['error' => 'Failed to prepare statement']);
    }
} else {
    echo json_encode(['error' => 'No query provided']);
}

$conn->close();
?>