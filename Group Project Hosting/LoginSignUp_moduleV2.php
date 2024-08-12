<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="loginSignupStyle_Finale.css">
    <link rel="icon" type="image/x-icon" href="/Login page/unihub-logo.png">
    <script >
        function register() {
            document.getElementById("login").style.left = "-450px";
            document.getElementById("register").style.left = "-30px";
            document.getElementById("btn").style.left = "129px";
            document.getElementById("form-box").style.paddingBottom = "80px";
        }

        function signin() {
            document.getElementById("login").style.left = "0px";
            document.getElementById("register").style.left = "100%";
            document.getElementById("btn").style.left = "0px";
            document.getElementById("form-box").style.paddingBottom = "40px";
        }

        function forget(event) {
            event.preventDefault();
            var x = document.getElementById("forget-password-pop-up");
            x.style.display = "flex";
        }

        function hidePopUp() {
            var x = document.getElementById("forget-password-pop-up");
            x.style.display = "none";
            var y = document.getElementById("reset-password-pop-up");
            y.style.display = "none";
        }

        // Function to show the reset password popup
        function showResetPasswordPopup() {
            console.log("Showing reset password popup."); // Debug log
            var popup = document.getElementById('reset-password-pop-up');
            if (popup) {
                popup.style.display = 'flex'; // Display the popup as flex
                console.log("Popup displayed."); // Debug log
            } else {
                console.log("Popup element not found."); // Debug log
            }
        }

        // Execute when the page loads
        window.onload = function() {
            console.log("Window loaded."); // Debug log
            // Check if the URL contains the showPopup parameter
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('showPopup') === 'true') {
                console.log("URL contains showPopup=true"); // Debug log
                showResetPasswordPopup();
            }
        };

        // Function to show the organizer sign-up pop-up
        function PopupOrganizer(event) {
            var x = document.getElementById("organizer-signup-pop-up");
            x.style.display = "flex";
        }

        // Function to hide the organizer sign-up pop-up
        function hidePopUpOrganizer() {
            var x = document.getElementById("organizer-signup-pop-up");
            x.style.display = "none";
        }
        
        // Function to validate password and confirm password fields
        document.getElementById("register").addEventListener("submit", function (event) {
            var password = document.getElementById("password").value;
            var confirmPassword = document.getElementById("confirm_password").value;

            if (password !== confirmPassword) {
                alert("Passwords do not match. Please try again.");
            }
        });
        
        //Login Show Password
        function showLoginPassword() {
            var passwordField = document.getElementById("password");
            var checkbox =document.getElementById("show-password-login");
        
            passwordField.type = checkbox.checked ? "text" : "password";
        }

        //Vendor Registeration Password Visiblility
        function togglePasswordVisibilitySignUp() {
            var passwordField = document.getElementById("sign-up-password-1");
            var checkbox = document.getElementById("show-password-register");

            if (checkbox.checked) {
                passwordField.type = "text";
            } else {
                passwordField.type = "password";
            }
        }

        //Oranizer Registeration Password Visiblility
        function togglePasswordVisibilityOrganizerRegisteration() {
            var passwordField = document.getElementById("org-password");
            var confirmPasswordField = document.getElementById("org-confirm-password");
            var checkbox = document.getElementById("show-password-checkbox-signup");

            if (checkbox.checked) {
                passwordField.type = "text";
                confirmPasswordField.type = "text";
            } else {
                passwordField.type = "password";
                confirmPasswordField.type = "password";
            }
        }

        //Reset Pop-up Password Visiblility
        function togglePasswordVisibilityResetPassword() {
            var passwordField = document.getElementById("new-password");
            var confirmPasswordField = document.getElementById("new-confirm-password");
            var checkbox = document.getElementById("show-password-checkbox-reset");

            if (checkbox.checked) {
                passwordField.type = "text";
                confirmPasswordField.type = "text";
            } else {
                passwordField.type = "password";
                confirmPasswordField.type = "password";
            }
        }


    </script>
</head>

<body style="margin: 0;">
    <div id="king" class="king">
        <div>
            <!-- Back button -->
            <a href="/Home page/Homepage.html" id="back-button" class="back-button">
                <img id="back-button" style="height: 90px; width: 100px;" src="home.png" alt="Back">
            </a>
        </div>

        <div>
            <div id="form-box" class="form-box">
                <!-- Logo inside form box -->
                <div class="logo-container">
                    <img class="logo" src="unihub-logo.png" alt="UniHub Logo">
                </div>

                <!-- Toggle button -->
                <div class="button-box">
                    <div id="btn" class="toggle-btn"></div>
                    <button id="log-in" onclick="signin()">Log in</button>
                    <button id="sign-up" onclick="register()">Sign Up</button>
                </div>

                <!-- Login form -->
                <form action="user_login_final.php" id="login" class="login-form" method="post">
                    <div class="radio-container">
                        <input class="radio-button" type="radio" name="user_type" value="vendor" checked> Vendor
                        <input class="radio-button" type="radio" name="user_type" value="organizer"> Organizer
                    </div>
                    <div>
                        <label>Email<br>
                        <input style="width: 320px;" type="text" name="email" required><br><br>
                    </div>
                    <div>
                        <label>Password<br>
                        <input id="password" name="password" type="password" required>
                        <div style="padding-top: 10px;">
                            <input id="show-password-login" type="checkbox" onclick="showLoginPassword()">Show Password
                        </div>
                    </div>
                
                    <div style="display: flex;">
                        <div class="log-in-button">
                            <button class="button-62">Log in</button>
                        </div>
                        <div id="forget-password" style="right: 0; position: absolute; padding-top: 35px;">
                            <a href="#" onclick="forget(event)">Forget password?</a>
                        </div>
                    </div>
                </form>                

                <!-- Signup form -->
                <form action="add_vendor_final.php" id="register" class="signup-form" method="post" style="left: 100%;">
                    <div>
                        <br>
                        <label for="signup_email">Email</label><br>
                        <input type="email" id="signup_email" name="signup_email" required><br><br>
                    </div>

                    <div>
                        <label for="phone-number">Phone Number</label><br>
                        <input id="phone-number" type="text" name="phone_number" required><br><br>
                    </div>
    
                    <div>
                        <label for="sign-up-password-1">Password</label><br>
                        <input id="sign-up-password-1" type="password" name="signup_password" required><br><br>
                    </div>
    
                    <div style="padding-top: 0px;">
                        <input id="show-password-register" type="checkbox" onclick="togglePasswordVisibilitySignUp()"> Show Password
                    </div><br>
    
                    <div style="display: flex;">
                        <div>
                            <button type="submit" class="button-62">Sign Up</button>
                            </div>
                            <div style="padding-left: 90px; padding-top: 15px;">
                            <a href="#" onclick="PopupOrganizer()">Organizer's Sign Up</a>
                        </div>
                    </div>
                </form>



            </div>
        </div>

        <!-- Forget Password Popup -->
        <div id="forget-password-pop-up" class="forget-password-pop-up">
            <div class="forget-password-pop-up-background-1">
                <div>
                    <a href="#" id="close-button" onclick="hidePopUp()"><img src="close-button.png" style="position: absolute; width: 40px; top: -25px; right: -25px;" alt="Close"></a>
                </div>
                
                <form action="verify-reset-password.php" method="POST" style="display: flex; flex-direction: column; align-items: center;">
                    <div>
                        <img class="forget-password-icon" src="forgot-password.png">
                     </div>
                    <div class="radio-container">
                        <input class="radio-button" type="radio" name="user_type" value="vendor" checked> Vendor
                        <input class="radio-button" type="radio" name="user_type" value="organizer"> Organizer
                    </div><br>

                    <div style="display: flex; flex-direction: column; align-items: center; padding-top: 10px;">
                        <label style="width: 320px;" for="reset-email">Enter your email address:</label>
                        <input type="email" id="reset-email" name="reset-email" required><br>
                        <label style="width: 320px;" for="reset-phone">Enter your phone number:</label>
                        <input type="tel" id="reset-phone" name="reset-phone" required><br>
                        <button type="submit" style="padding-left: 140px; padding-right: 140px; border-radius: 25px; padding-top: 10px; padding-bottom: 10px; font-weight: bolder; background-color: #2a2438; color: #ebe9ef; cursor: pointer; margin-top: 10px;">Verify</button>
                    </div>
                </form>

            </div>
        </div>

        <!-- Reset Password Popup -->
        <div id="reset-password-pop-up" class="reset-password-pop-up">
            <div class="reset-password-pop-up-background">
                <div>
                    <a style="right: -30px;top: -20px" href="#" id="close-button" onclick="hidePopUp()"><img src="close-button.png" style="position: absolute; width: 40px; top: 18%; right:34%;" alt="Close"></a>
                </div>
                <form action="reset-password-pop-up.php" method="POST">

                <input type="hidden" name="user_type" value="<?php echo htmlspecialchars($_GET['user_type']); ?>">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($_GET['email']); ?>">

                    <div>
                        <img style="z-index: 5; position: absolute; width: 130px; left: 37.5%; top: 20px;" src="global.png">
                    </div>

                    <div style="display: flex; flex-direction: column; align-items: center; padding-top: 180px;">
                        <div >
                            <label  for="new-password">New Password</label><br>
                            <input style="width: 320px;" type="password" id="new-password" name="reset-password" required><br><br>
                        </div>
                        <div>
                            <label for="confirm-password">Confirm Password</label><br>
                            <input style="width: 320px;" type="password" id="new-confirm-password" name="confirm_password" required><br>
                        </div>
                        <div style="padding-top: 12px;left: 0;position: absolute;top:70% ;padding-left: 18%;">
                            <input id="show-password-checkbox-reset" type="checkbox" onclick="togglePasswordVisibilityResetPassword()">Show Password
                        </div><br>
                        <div style="padding-top: 30px;">
                            <button style="padding-left: 110px; padding-right: 110px; border-radius: 25px; padding-top: 10px; padding-bottom: 10px; font-weight: bolder; background-color: #2a2438; color: #ebe9ef; cursor: pointer;">Reset Password</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

<!-- Organizer Sign up Popup -->
<div id="organizer-signup-pop-up" class="pop-up">
    <div class="pop-up-background">
        <a href="#" id="close-organizer-signup" onclick="hidePopUpOrganizer()" style="position: absolute; right: -15px; top: -15px;">
            <img src="close-button.png" alt="Close" style="position: absolute; width: 40px; top: 18%; right: 34%;">
        </a>
        <form action="organizer_signup.php" method="post">
            <img src="add-friend.png" alt="Add Friend" style="z-index: 5; position: absolute; width: 130px; left: 37.5%; top: 20px;">
            <div style="display: flex; flex-direction: column; align-items: center; padding-top: 180px;">
                <div>
                    <label for="org-username">Enter Staff Username</label><br>
                    <input type="text" id="org-username" name="username" style="width: 320px;" required><br><br>
                </div>
                <div>
                    <label for="org-email">Staff Email</label><br>
                    <input type="email" id="org-email" name="email" style="width: 320px;" required><br><br>
                </div>
                <div>
                    <label for="org-password">Password</label><br>
                    <input type="password" id="org-password" name="password" style="width: 320px; " required><br>
                </div>
                <div style="padding-top:20px;">
                    <label for="org-confirm-password" >Confirm Password</label><br>
                    <input type="password" id="org-confirm-password" name="confirm_password" style="width: 320px;" required><br>
                </div>
                <div style="padding-top: 12px; position: absolute; top: 80%; left: 85px;">
                    <input id="show-password-checkbox-signup" type="checkbox" onclick="togglePasswordVisibilityOrganizerRegisteration()" style="cursor: pointer;"> Show Password
                </div><br>
                <div style="padding-top: 30px; padding-bottom: 40px;">
                    <button type="submit" style="padding-left: 110px; padding-right: 110px; border-radius: 25px; padding-top: 10px; padding-bottom: 10px; font-weight: bolder; background-color: #2a2438; color: #ebe9ef; cursor: pointer;">Sign Up</button>
                </div>
            </div>
        </form>
    </div>
</div>


    </div>
</body>

</html>
