<?php
// Always start the session at the top
session_start();
// Include the database connection file
require_once 'connection.php';

// Variable to hold any login error messages
$error_message = '';

// Check if the form has been submitted
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $pwd = $_POST['pwd'];

    // Prepare a statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT user_id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if a user with that email exists (should be exactly one)
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        // --- BONUS: Verifying the MD5 hashed password ---
        // This checks if the submitted password, once hashed with MD5, matches the one in the database.
        if (md5($pwd) == $user['password']) {
            // Passwords match! Create the session for the user.
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            // Redirect to the welcome page
            header('location: welcome.php');
            exit(); // Stop script execution after redirect
        }
    }
    
    // If the script reaches here, the login failed
    $error_message = 'Invalid email or password.';
}
?>
<html>
<head>
    <title>Login Page</title>
    <!-- BONUS: CSS Styling for the form -->
    <style type="text/css">
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; display: flex; justify-content: center; align-items: center; min-height: 100vh;}
        .container { width: 100%; max-width: 400px; padding: 20px; background: #fff; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px 0; }
        input[type="email"], input[type="password"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 3px; box-sizing: border-box; }
        input[type="submit"] { width: 100%; padding: 10px; background: #337ab7; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 16px; }
        input[type="submit"]:hover { background: #286090; }
        .error { color: #d9534f; text-align: center; margin-bottom: 15px; }
        .success { color: #5cb85c; text-align: center; margin-bottom: 15px; }
        .form-link { text-align: center; margin-top: 15px; }
    </style>
    <!-- BONUS: Client-side JavaScript Validation -->
    <script>
        function validateForm() {
            const email = document.forms["loginForm"]["email"].value;
            const pwd = document.forms["loginForm"]["pwd"].value;
            if (email === "" || pwd === "") {
                alert("Both email and password must be filled out.");
                return false; // Prevents the form from submitting
            }
            return true; // Allows the form to submit
        }
    </script>
</head>
<body>
<div class="container">
    <h1>Login</h1>
    
    <?php // Show a success message if redirected from registration
    if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <p class="success">Registration successful! Please log in.</p>
    <?php endif; ?>
    
    <?php // Show an error message if login fails
    if (!empty($error_message)): ?>
        <p class="error"><?php echo htmlspecialchars($error_message); ?></p>
    <?php endif; ?>

    <form name="loginForm" action="login.php" method="post" onsubmit="return validateForm()">
        <table align="center">
            <tr><td>Email:</td><td><input type="email" name="email" required /></td></tr>
            <tr><td>Password:</td><td><input type="password" name="pwd" required /></td></tr>
            <tr><td colspan="2"><input type="submit" name="submit" value="Login" /></td></tr>
        </table>
    </form>
    <div class="form-link">Don't have an account? <a href="register.php">Register here</a>.</div>
</div>
</body>
</html>

