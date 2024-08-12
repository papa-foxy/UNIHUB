<?php
// Include database connection
include 'conn.php';

// Get form data from POST request
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Validate and sanitize input fields (you should implement proper validation)

// Check if passwords match
if ($password !== $confirm_password) {
    echo "<script>alert('Passwords do not match.');
    window.location.href = 'LoginSignUp_module.html';</script>";
    exit; // Exit if passwords don't match
}

// Check if the username and email exist in the database
$sql = "SELECT * FROM organizer WHERE ORG_NAME = ? AND ORG_EMAIL = ?";
if ($stmt = $conn->prepare($sql)) {
    // Bind parameters and execute the query
    $stmt->bind_param('ss', $username, $email);
    $stmt->execute();
    
    // Store the result
    $stmt->store_result();
    

    // Check if a row exists (i.e., username and email match)
    if ($stmt->num_rows > 0) {
        // Update organizer password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $update_sql = "UPDATE organizer SET ORG_PASSWORD = ? WHERE ORG_NAME = ? AND ORG_EMAIL = ?";

        if ($update_stmt = $conn->prepare($update_sql)) {
            $update_stmt->bind_param('sss', $hashed_password, $username, $email);
            
            if ($update_stmt->execute()) {
                echo "<script>alert('Registeration is successfully. Please Log in again');
                window.location.href = 'LoginSignUp_module.html';</script>";
            } else {
                echo "<script>alert('Registeration is unsuccessfully.');
                window.location.href = 'LoginSignUp_module.html';</script>";
            }
            
            // Close the statement
            $update_stmt->close();
        } else {
            echo "<script>alert('Database error.');
            window.location.href = 'LoginSignUp_module.html';</script>" . $conn->error;
        }
    } else {
        echo "<script>alert('Username and Email do not match records.');
         window.location.href = 'LoginSignUp_module.html';</script>";
    }
    
    // Close the statement
    $stmt->close();
} else {
    echo "<script>alert('Database error.');</script>" . $conn->error;
}

// Close the connection
$conn->close();
?>
