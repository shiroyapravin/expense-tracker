<?php
// register.php - User registration process

// Include database connection
require 'db.php';

$error = '';
$success = '';

// Check if the form was submitted using POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect user input
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if fields are not empty
    if (!empty($username) && !empty($password)) {

        // Escape special characters to prevent basic SQL Injection issues
        // (For production, prepared statements are better, but keeping it simple here)
        $username = $conn->real_escape_string($username);

        // Check if username already exists
        $check_query = "SELECT * FROM users WHERE username = '$username'";
        $result = $conn->query($check_query);

        if ($result->num_rows > 0) {
            $error = "Username already exists. Please choose another one.";
        } else {
            // Hash the password securely
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert into database
            $sql = "INSERT INTO users (username, password) VALUES ('$username', '$hashed_password')";

            if ($conn->query($sql) === TRUE) {
                $success = "Registration successful! You can now <a href='login.php'>login here</a>.";
            } else {
                $error = "Error: " . $conn->error;
            }
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <h2>Register</h2>

        <?php if ($error) {
            echo "<p class='error-msg'>$error</p>";
        } ?>
        <?php if ($success) {
            echo "<p class='success-msg'>$success</p>";
        } ?>

        <form action="register.php" method="POST">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>

</html>