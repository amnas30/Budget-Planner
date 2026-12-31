<?php

require_once "db.php";
require_once "auth.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $amount = $_POST["amount"] ?? "";
    $expense_date = $_POST["expense_date"] ?? "";
    $user_id = $_SESSION["user_id"];

    $date = DateTime::createFromFormat("!Y-m-d", $expense_date);

    if (!is_numeric($amount) || !is_finite((float)$amount) || (float)$amount <= 0 || (float)$amount > 99999999.99) {
        $message = "Please enter a valid expense amount.";
    } elseif (!$date || $date->format("Y-m-d") !== $expense_date) {
        $message = "Please enter a valid expense date.";
    } else {
        $stmt = $conn->prepare("INSERT INTO expenses (user_id, amount, expense_date) VALUES (?, ?, ?)");
        $stmt->bind_param("ids", $user_id, $amount, $expense_date);

        if ($stmt->execute()) {
            $message = "Expense saved successfully!";
        } else {
            $message = "Error saving expense.";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Expense - Budget Planner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Budget Planner</h1>
    <h2>Add Expense</h2>

    <p>Enter the expense that you have made.</p>

    <?php if ($message !== ""): ?>
        <p><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>

    <form action="addexpense.php" method="POST">

        <label for="amount">Expense Amount ($)</label>
        <input type="number" id="amount"
               name="amount" step="0.01"
               min="0.01" placeholder="Enter amount"
               required>

        <label for="expense_date">Date of Expense</label>
        <input type="date" id="expense_date"
               name="expense_date" required>

        <button type="reset">Reset</button>
        <button type="submit">Save Expense</button>

    </form>

    <a href="homepage.php" class="menu-button">Back to Homepage</a>

</div>

</body>
</html>
