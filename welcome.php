<?php
// Start the session to access session variables
session_start();

// Check if the user is logged in. If not, redirect to the login page.
if (!isset($_SESSION['name'])) {
    header('location: login.php');
    exit();
}
?>
<html>
<head>
    <title>Welcome</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background-color: #f4f4f4; }
        .container { text-align: center; padding: 40px; border-radius: 10px; background-color: white; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h1 { color: darkgreen; }
        a { color: #d9534f; text-decoration: none; font-weight: bold; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
        <p>You have successfully logged in.</p>
        <p><a href="logout.php">Logout</a></p>
    </div>
</body>
</html>
