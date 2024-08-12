<?php
// Include database connection
include 'conn.php';

// Get email and password from POST request
$email = $_POST['signup_email'];
$password = $_POST['signup_password'];
$phone_number = $_POST['phone_number'];

// Check if the email already exists
$stmt = $conn->prepare("SELECT VEN_EMAIL FROM vendor WHERE VEN_EMAIL = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "<script>
        alert('Email already registered. Please use a different email.');
        window.location.href = 'LoginSignUp_module.php';
    </script>";
} else {
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Prepare the SQL query
    $stmt = $conn->prepare("INSERT INTO vendor (VEN_EMAIL, VEN_PASSWORD, VEN_PHONENUM) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $hashed_password, $phone_number);

    // Execute the query
    if ($stmt->execute()) {
        echo "<script>
            alert('Vendor registered successfully.');
            window.location.href = 'LoginSignUp_module.html';
        </script>";
    } else {
        echo "<script>
            alert('Vendor registration unsuccessful.');
            window.location.href = 'LoginSignUp_module.html';
        </script>";
        error_log("Database error: " . $stmt->error); // Log the error
    }
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
