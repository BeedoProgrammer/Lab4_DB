<?php
// 1. Start the session and include the connection file
session_start();
require_once 'connection.php';

// 2. Check if the form was submitted
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pwd = $_POST['pwd'];
    $confirm_pwd = $_POST['confirm_pwd'];
    $errors = [];

    // 3. Server-side validation
    if (empty($name) || empty($email) || empty($pwd) || empty($confirm_pwd)) {
        $errors[] = "All fields are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if ($pwd !== $confirm_pwd) {
        $errors[] = "Passwords do not match.";
    }

    // 4. Check if email already exists in the database
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $errors[] = "Email already exists.";
        }
        $stmt->close();
    }

    // 5. If there are no errors, hash password and insert the new user
    if (empty($errors)) {
        // IMPORTANT: Hash the password for security
        $hashed_password = password_hash($pwd, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed_password);

        if ($stmt->execute()) {
            // Redirect to login page on successful registration
            header('location: login.php?status=success');
            exit();
        } else {
            $errors[] = "Registration failed. Please try again.";
        }
        $stmt->close();
    }
}
?>
<html>
<head>
    <title>Registration Page</title>
    <style type="text/css">
        /* (Same styles as login page) */
        input { border: 1px solid olive; border-radius: 5px; }
        h1 { color: darkgreen; font-size: 22px; text-align: center; }
        .error { color: red; text-align: center; }
        .success { color: green; text-align: center; }
    </style>
    <script>
        function validateForm() {
            let name = document.forms["registerForm"]["name"].value;
            let email = document.forms["registerForm"]["email"].value;
            let pwd = document.forms["registerForm"]["pwd"].value;
            let confirm_pwd = document.forms["registerForm"]["confirm_pwd"].value;

            if (name == "" || email == "" || pwd == "" || confirm_pwd == "") {
                alert("All fields must be filled out.");
                return false;
            }
            if (pwd !== confirm_pwd) {
                alert("Passwords do not match.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

    <h1>Register</h1>

    <form name="registerForm" action="register.php" method="post" onsubmit="return validateForm()">
        <table cellspacing="5" align="center">
            <tr><td>User name:</td><td><input type="text" name="name" /></td></tr>
            <tr><td>Email:</td><td><input type="email" name="email" /></td></tr>
            <tr><td>Password:</td><td><input type="password" name="pwd" /></td></tr>
            <tr><td>Confirm Password:</td><td><input type="password" name="confirm_pwd" /></td></tr>
            <tr><td></td><td><input type="submit" name="submit" value="Register" /></td></tr>
        </table>
    </form>
    <p style="text-align:center;">Already have an account? <a href="login.php">Login here</a>.</p>

    <?php
    // Display any registration errors
    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo '<p class="error">' . $error . '</p>';
        }
    }
    ?>

</body>
</html>
