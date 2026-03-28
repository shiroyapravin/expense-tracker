<?php
// delete.php - Securely delete a transaction

session_start();
require 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get the transaction ID from the URL
if (isset($_GET['id'])) {
    $transaction_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Securely delete ONLY if the transaction belongs to the logged-in user
    // This prevents someone from deleting others' data by changing the ID in the URL
    $sql = "DELETE FROM transactions WHERE id = $transaction_id AND user_id = $user_id";

    if ($conn->query($sql) === TRUE) {
        // Redirect back to dashboard after successful deletion
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    // If no ID is provided, go back to dashboard
    header("Location: dashboard.php");
    exit();
}
?>