<?php
// dashboard.php - Main user dashboard

// Start the session to check if user is logged in
session_start();
require 'db.php';

// If user is not logged in, redirect them to login page (login.php)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Calculate total income
$income_query = "SELECT SUM(amount) AS total_income FROM transactions WHERE user_id = $user_id AND type = 'Income'";
$income_result = $conn->query($income_query);
$income_row = $income_result->fetch_assoc();
$total_income = $income_row['total_income'] ? $income_row['total_income'] : 0;

// Calculate total expense
$expense_query = "SELECT SUM(amount) AS total_expense FROM transactions WHERE user_id = $user_id AND type = 'Expense'";
$expense_result = $conn->query($expense_query);
$expense_row = $expense_result->fetch_assoc();
$total_expense = $expense_row['total_expense'] ? $expense_row['total_expense'] : 0;

// Balance (Income - Expense)
$balance = $total_income - $total_expense;

// Retrieve all transactions for the logged-in user
$transactions_query = "SELECT * FROM transactions WHERE user_id = $user_id ORDER BY created_at DESC";
$transactions_result = $conn->query($transactions_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <div class="dashboard-header">
            <h3>Welcome, <?php echo htmlspecialchars($username); ?>!</h3>
        </div>

        <div class="balance-card">
            <p>Total Balance</p>
            <h2 class="<?php echo ($balance >= 0) ? 'positive' : 'negative'; ?>">₹<?php echo number_format($balance, 2); ?></h2>
            <p style="font-size: 14px; color: #666; margin-top: 10px;">
                <span class="positive">Income: ₹<?php echo number_format($total_income, 2); ?></span> |
                <span class="negative">Expense: ₹<?php echo number_format($total_expense, 2); ?></span>
            </p>
        </div>

        <a href="add.php" class="action-links">+ Add New Transaction</a>

        <h3 style="margin-top: 20px;">Recent Transactions</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($transactions_result->num_rows > 0): ?>
                        <?php while ($row = $transactions_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                <td><?php echo htmlspecialchars($row['description']); ?></td>
                                <td class="<?php echo ($row['type'] == 'Income') ? 'positive' : 'negative'; ?>">
                                    <?php echo $row['type']; ?>
                                </td>
                                <td>₹<?php echo number_format($row['amount'], 2); ?></td>
                                <td>
                                    <a href="delete.php?id=<?php echo $row['id']; ?>" 
                                       class="btn-delete" 
                                       onclick="return confirm('Are you sure you want to delete this record?');">
                                       Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No transactions found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>