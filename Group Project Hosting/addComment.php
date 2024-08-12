<?php
// addComment.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    include 'conn.php';

    // Check if POST data is set
    if (isset($_POST['inquiry']) && isset($_POST['ven_id'])) {
        // Sanitize inputs 
        $inquiry = htmlspecialchars($_POST['inquiry']);
        $ven_id = intval($_POST['ven_id']); 

        // Prepare and execute SQL statement
        $stmt = $conn->prepare("INSERT INTO inquiries (inquiry, ven_id) VALUES (?, ?)");
        $stmt->bind_param("si", $inquiry, $ven_id); // "si" for string and integer types

        if ($stmt->execute()) {
            echo "<script>alert('Inquiry submitted successfully.');
                window.location.href = 'VendorHelpService.php?ven_id=$ven_id';
                </script>";
            
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Missing or incomplete POST data.";
    }

    $conn->close();
} else {
    echo "Invalid request method.";
}
?>