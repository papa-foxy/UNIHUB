<?php

include 'conn.php';

// Retrieve values from form using POST method
$user_type = $_POST['user_type'];
$email = $_POST['email'];
$new_password = trim($_POST['reset-password']);
$confirm_password = $_POST['confirm_password'];

// Check if passwords match
if ($new_password !== $confirm_password) {
    echo "<script>alert('Passwords do not match.'); window.history.back();</script>";
    exit();
}

$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Determine table and column names based on the user type
$table = ($user_type === 'vendor') ? 'vendor' : 'organizer';
$update_password_column = $table == 'vendor' ? 'VEN_PASSWORD' : 'ORG_PASSWORD';
$email_column = $table == 'vendor' ? 'VEN_EMAIL' : 'ORG_EMAIL';

// Prepare SQL statement with placeholders
$sql = "UPDATE $table SET $update_password_column = ? WHERE $email_column = ?";

// Use prepared statements to prevent SQL injection
if ($stmt = $conn->prepare($sql)) {
    // Bind the parameters
    $stmt->bind_param('ss', $hashed_password, $email);

    // Execute the query
    if ($stmt->execute()) {
        echo "<script>alert('Password reset successfully. Please log in again.');
              window.location.href = 'LoginSignUp_module.html';</script>";
    } else {
        // Fetch and display error details
        $error = $stmt->error;
        echo "<script>alert('Password reset failed: $error');
        window.location.href = 'LoginSignUp_module.html';
        </script>";
    }

    // Close the statement
    $stmt->close();
} else {
    // Handle errors in preparing the statement
    $error = $conn->error;
    echo "<script>alert('Database error: $error');</script>";
}

// Close the connection
$conn->close();
?>
