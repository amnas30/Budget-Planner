<?php
require_once "db.php";
require_once "auth.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $amount = $_POST["amount"] ?? "";
    $user_id = $_SESSION["user_id"];

    if (!is_numeric($amount) || !is_finite((float)$amount) || (float)$amount <= 0 || (float)$amount > 99999999.99) {
        $message = "Please enter a valid budget amount.";
    } else {
        $stmt = $conn->prepare("INSERT INTO budgets (user_id, amount) VALUES (?, ?)");
        $stmt->bind_param("id", $user_id, $amount);

        if ($stmt->execute()) {
            $message = "Budget saved successfully!";
        } else {
            $message = "Error saving budget.";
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
    <title>Create Budget - Budget Planner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Budget Planner</h1>
    <h2>Create Budget</h2>

    <p>Enter the amount you want to budget.</p>

    <?php if ($message !== ""): ?>
        <p><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>

    <form action="createbudget.php" method="POST">

        <label for="amount">Budget Amount ($)</label>
        <input type="number" id="amount"
               name="amount" step="0.01"
               min="0.01" placeholder="Enter budget amount"
               required>

        <button type="reset">Reset</button>
        <button type="submit">Save Budget</button>

    </form>

    <a href="homepage.php" class="menu-button">Back to Homepage</a>

</div>

</body>
</html>
