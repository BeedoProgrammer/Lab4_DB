<?php
// Always start the session at the top
session_start();
// Include the database connection file
require_once 'connection.php';

// Array to hold any validation errors
$errors = [];

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pwd = $_POST['pwd'];
    $confirm_pwd = $_POST['confirm_pwd'];

    // --- Server-Side Validation ---
    if (empty($name) || empty($email) || empty($pwd) || empty($confirm_pwd)) {
        $errors[] = "All fields are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if ($pwd !== $confirm_pwd) {
        $errors[] = "Passwords do not match.";
    }

    // Check if the email already exists in the database
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $errors[] = "An account with this email already exists.";
    }
    $stmt->close();

    // If there are no validation errors, proceed with registration
    if (empty($errors)) {
        // --- BONUS: Using MD5 for password hashing ---
        // WARNING: MD5 is not secure for real websites. This is for academic/learning purposes only.
        $hashed_password = md5($pwd);

        // Prepare a statement to insert the new user, preventing SQL injection
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed_password);
        
        if ($stmt->execute()) {
            // Registration successful! Redirect to the login page with a success message.
            header("location: login.php?status=success");
            exit(); // Stop script execution after redirect
        } else {
            $errors[] = "Error: Could not register. Please try again later.";
        }
        $stmt->close();
    }
}
?>
<html>
<head>
    <title>Registration Page</title>
    <!-- BONUS: CSS Styling for the form (matches login.php) -->
    <style type="text/css">
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; display: flex; justify-content: center; align-items: center; min-height: 100vh;}
        .container { width: 100%; max-width: 400px; padding: 20px; background: #fff; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px 0; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 3px; box-sizing: border-box; }
        input[type="submit"] { width: 100%; padding: 10px; background: #5cb85c; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 16px; }
        input[type="submit"]:hover { background: #4cae4c; }
        .error-list { color: #d9534f; list-style: none; padding: 0; margin-bottom: 15px; text-align: left; }
        .form-link { text-align: center; margin-top: 15px; }
    </style>
    <!-- BONUS: Client-side JavaScript Validation -->
    <script>
        function validateForm() {
            const name = document.forms["regForm"]["name"].value;
            const email = document.forms["regForm"]["email"].value;
            const pwd = document.forms["regForm"]["pwd"].value;
            const confirm_pwd = document.forms["regForm"]["confirm_pwd"].value;
            
            if (name === "" || email === "" || pwd === "" || confirm_pwd === "") {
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
<div class="container">
    <h1>Register</h1>
    
    <?php // If there are any server-side errors, display them here
    if (!empty($errors)): ?>
        <ul class="error-list">
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form name="regForm" action="register.php" method="post" onsubmit="return validateForm()">
        <table align="center">
            <tr><td>Name:</td><td><input type="text" name="name" required /></td></tr>
            <tr><td>Email:</td><td><input type="email" name="email" required /></td></tr>
            <tr><td>Password:</td><td><input type="password" name="pwd" required /></td></tr>
            <tr><td>Confirm Password:</td><td><input type="password" name="confirm_pwd" required /></td></tr>
            <tr><td colspan="2"><input type="submit" name="submit" value="Register" /></td></tr>
        </table>
    </form>
    <div class="form-link">Already have an account? <a href="login.php">Login here</a>.</div>
</div>
</body>
</html>

