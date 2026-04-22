<?php
include 'config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user inputs
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    // Fetch user details from the database
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Check if the password matches the hashed password in the database
        if (password_verify($password, $row['password_hash'])) { // Use 'password_hash' instead of 'password'
            // Set session variables
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $row['role'];
            // Redirect to dashboard or homepage
            header("Location: index.php");
            exit();
        } else {
            // Invalid password
            echo "<script>alert('Invalid password. Please try again.');</script>";
        }
    } else {
        // No user found with the provided username
        echo "<script>alert('No user found with that username. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" type="text/css" href="style1.css">
    <link rel="icon" type="image/png" href="logo.jpg">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <p class="welcome-message">Welcome back!</p>
            <form method="post" action="login.php">
                <h2>Login</h2>
                <label>Username:</label>
                <input type="text" name="username" required>
                <label>Password:</label>
                <input type="password" name="password" required>
                <button type="submit">Login</button>
                <p>Don't have an account? <a href="register.php">Sign up here</a></p>
            </form>
        </div>
    </div>
</body>
</html>