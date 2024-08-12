<?php

include 'conn.php';

// Retrieve input from login form 
$user_type = $_POST['user_type'];
$user_email = $_POST['email'];
$user_password = $_POST['password'];

// Determine table in the database based on user type
$table = $user_type === 'vendor' ? 'vendor' : 'organizer';

// Set column names based on the user type
$email_column = $table === 'vendor' ? 'VEN_EMAIL' : 'ORG_EMAIL';
$password_column = $table === 'vendor' ? 'VEN_PASSWORD' : 'ORG_PASSWORD';

// Prepare SQL statement with placeholders
$sql = "SELECT $password_column FROM $table WHERE $email_column = ?";

// Use prepared statements to prevent SQL injection
if ($stmt = $conn->prepare($sql)) {
    // Bind the parameters
    $stmt->bind_param('s', $user_email); // 's' stands for string

    // Execute the query
    $stmt->execute();

    // Store the result locally
    $stmt->store_result();

    // Check if any row is returned
    if ($stmt->num_rows > 0) {
        // Bind the result
        $stmt->bind_result($hashed_password);

        // Fetch the result
        $stmt->fetch();

        // Verify the password using password_verify
        if (password_verify($user_password, $hashed_password)) {
            // Password is correct
            if($table=='vendor'){
                echo "<script>
                alert('Login vendor.');
                 window.location.href = '../Vendor Page/CSC264_Vendor_Profile_Module_1.html?session=$hashed_password';// Redirect to your dashboard or desired page
            </script>";
            }else if($table=='organizer'){
                echo "<script>
                alert('Login organizer.');
                 window.location.href = '../Organization Page/CSC264_Organizer_Profile_Module_1.html?session=$hashed_password';// Redirect to your dashboard or desired page
            </script>";
            }
           
        } else {
            // Password is incorrect
            // Debugging output
            echo "<script>
                    alert('Invalid password.');
                  window.location.href = '../Login Page/LoginSignUp_module.html'; // Redirect back to login page
                </script>";
        }
    } else {
        // Email not found
        echo "<script>
            alert('Login unsuccessful. Email not found.');
            window.location.href = 'LoginSignUp_module.html'; // Redirect back to login page
        </script>";
    }

    // Close the statement
    $stmt->close();
} else {
    // Handle error in preparing the statement
    echo "<script>alert('Database error. Please try again later.');</script>";
}

//
?>