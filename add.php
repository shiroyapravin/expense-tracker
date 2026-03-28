<?php
// add.php - Add a new transaction

session_start();
require 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Process the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];

    // Validate inputs
    if (!empty($type) && !empty($amount) && !empty($description)) {

        // Escape description text
        $description = $conn->real_escape_string($description);

        // Ensure amount is safe
        if (!is_numeric($amount) || $amount < 0) {
            $error = "Amount must be a valid positive number.";
        } else {
            // Insert transaction into the database
            $sql = "INSERT INTO transactions (user_id, type, amount, description) VALUES ($user_id, '$type', $amount, '$description')";

            if ($conn->query($sql) === TRUE) {
                // Redirect back to dashboard on success, or show a message
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Error adding transaction: " . $conn->error;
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
    <title>Add Transaction - Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <h2>Add Transaction</h2>

        <?php if ($error) {
            echo "<p class='error-msg'>$error</p>";
        } ?>
        <?php if ($success) {
            echo "<p class='success-msg'>$success</p>";
        } ?>

        <form action="add.php" method="POST">
            <label>Type</label>
            <select name="type" required>
                <option value="Income">Income</option>
                <option value="Expense">Expense</option>
            </select>

            <label>Amount (₹)</label>
            <input type="number" name="amount" step="0.01" min="0" required>

            <label>Description (What was this for?)</label>
            <input type="text" name="description" required>

            <button type="submit">Add Transaction</button>
        </form>

        <a href="dashboard.php" class="action-links">Back to Dashboard</a>
    </div>
</body>

</html>