<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate user inputs
    $username = $conn->real_escape_string(trim($_POST['username']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = trim($_POST['password']);
    $role = $conn->real_escape_string($_POST['role']);

    // Hash the password for security
    $password_hash = password_hash($password, PASSWORD_BCRYPT);

    // Check if the username already exists
    $check_username = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check_username->bind_param("s", $username);
    $check_username->execute();
    $check_username->store_result();

    if ($check_username->num_rows > 0) {
        $error = "The username is already taken. Please choose a different username.";
        $check_username->close();
    } else {
        // Proceed with inserting the new user
        $check_username->close();
        $sql = $conn->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $sql->bind_param("ssss", $username, $email, $password_hash, $role);

        if ($sql->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $error = "An error occurred during registration. Please try again.";
        }

        $sql->close();
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link rel="stylesheet" type="text/css" href="style1.css">
    <link rel="icon" type="image/png" href="logo.jpg">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <p class="welcome-message">Welcome to Travel and Tours</p>
            <form method="post" action="register.php">
                <h2>Sign Up</h2>
                <?php 
                if (isset($error)) {
                    echo "<p style='color:red;'>$error</p>";
                }
                ?>
                <label>Username:</label>
                <input type="text" name="username" required>
                <label>Email:</label>
                <input type="email" name="email" required>
                <label>Password:</label>
                <input type="password" name="password" required>
                <label>Role:</label>
                <select name="role">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit">Register</button>
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </form>
        </div>
    </div>
</body>
</html>