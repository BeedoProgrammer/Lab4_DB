<?php
// 1. Start the session and include the connection file
session_start();
require_once 'connection.php';

// 2. Check if the form was submitted
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $pwd = $_POST['pwd'];

    // 3. Prepare statement to find user by email
    $stmt = $conn->prepare("SELECT user_id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        // 4. Verify the hashed password
        if (password_verify($pwd, $user['password'])) {
            // Password is correct, set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            header('location: welcome.php');
            exit();
        }
    }
    
    // If we reach here, login failed
    $error_message = 'You entered email or password is incorrect';
}
?>
<html>
<head>
    <title>Login Page</title>
    <style type="text/css">
        /* (Same styles as registration page) */
        input { border: 1px solid olive; border-radius: 5px; }
        h1 { color: darkgreen; font-size: 22px; text-align: center; }
        .error { color: red; text-align: center; }
        .success { color: green; text-align: center; }
    </style>
    <script>
        function validateForm() {
            let email = document.forms["loginForm"]["email"].value;
            let pwd = document.forms["loginForm"]["pwd"].value;
            if (email == "" || pwd == "") {
                alert("Both email and password must be filled out.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

    <h1>Login</h1>

    <?php
    // Show a success message if redirected from registration
    if (isset($_GET['status']) && $_GET['status'] == 'success') {
        echo '<p class="success">Registration successful! Please log in.</p>';
    }
    ?>

    <form name="loginForm" action="login.php" method="post" onsubmit="return validateForm()">
        <table cellspacing="5" align="center">
            <tr><td>Email:</td><td><input type="email" name="email" /></td></tr>
            <tr><td>Password:</td><td><input type="password" name="pwd" /></td></tr>
            <tr><td></td><td><input type="submit" name="submit" value="Submit" /></td></tr>
        </table>
    </form>
    <p style="text-align:center;">Don't have an account? <a href="register.php">Register here</a>.</p>

    <?php
    // Display login error message if it exists
    if (isset($error_message)) {
        echo '<p class="error">' . $error_message . '</p>';
    }
    ?>

</body>
</html>

