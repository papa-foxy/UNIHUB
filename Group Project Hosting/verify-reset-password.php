<?php
include 'conn.php';

// Retrieve input from form
$user_type = $_POST['user_type'];
$email = $_POST['reset-email'];
$phoneNumber = $_POST['reset-phone'];

// Trim and sanitize inputs (assuming you've implemented proper sanitization in your 'conn.php' file)
$email = trim($email);
$phoneNumber = trim($phoneNumber);

// Determine table in the database
$table = $user_type === 'vendor' ? 'vendor' : 'organizer';

// Set column names based on the user type
$email_column = $table === 'vendor' ? 'VEN_EMAIL' : 'ORG_EMAIL';
$phone_column = $table === 'vendor' ? 'VEN_PHONENUM' : 'ORG_PHONENUM';

// Prepare SQL statement with placeholders
$sql = "SELECT * FROM $table WHERE $email_column = ?";

// Use prepared statements to prevent SQL injection
if ($stmt = $conn->prepare($sql)) {
    // Bind the parameter
    $stmt->bind_param('s', $email); // 's' stands for string

    // Execute the query
    $stmt->execute();

    // Get the result
    $result = $stmt->get_result();

    // Check if any row is returned
    if ($result->num_rows > 0) {
        // Fetch the row
        $row = $result->fetch_assoc();

        // Verify the phone number
        $storedPhoneNumber = $row[$phone_column];
        if ($storedPhoneNumber == $phoneNumber) {
            // Phone number is correct
            echo "<script>
                    window.location.href = 'LoginSignUp_module.html?showPopup=true&user_type=$user_type&email=$email';
                </script>";
            echo "<a href='reset-password-pop-up.php?i=$user_type'</a>;>";
            // Proceed with password reset or further actions
        } else {
            // Phone number is incorrect
            echo "<script>alert('Wrong phone number. Try again');
                     window.location.href = 'LoginSignUp_module.html';    
            </script>";
        }
    } else {
        // Email not found
        echo "<script>alert('Email not found.')window.location.href = 'LoginSignUp_module.html';    
            </script>";
    }

    // Close the statement
    $stmt->close();
} else {
    // Handle error in preparing the statement
    echo "<script>alert('Database error.');</script>";
}

// Close the connection
$stmt->close();
$conn->close();
?>
