<?php

require_once "auth.php";
require_once "db.php";

$user_id = $_SESSION["user_id"];
$summaryType = $_GET["summaryType"] ?? "";
$total = 0;
$lastDate = null;
$message = "";

if ($summaryType === "income") {
    $stmt = $conn->prepare("SELECT COALESCE(SUM(amount), 0) AS total, MAX(income_date) AS last_date FROM income WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    $total = $result["total"];
    $lastDate = $result["last_date"];
    $stmt->close();
} elseif ($summaryType === "expenses") {
    $stmt = $conn->prepare("SELECT COALESCE(SUM(amount), 0) AS total, MAX(expense_date) AS last_date FROM expenses WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    $total = $result["total"];
    $lastDate = $result["last_date"];
    $stmt->close();
} elseif ($summaryType === "budget") {
    $stmt = $conn->prepare("SELECT amount FROM budgets WHERE user_id = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result) {
        $total = $result["amount"];
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Planner - View Summary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Budget Planner</h1>
    <h2>View Summary</h2>

    <p>Select the financial information you want to view.</p>

    <form action="summary.php" method="GET">

        <label for="summaryType">Select Summary Type</label>

        <select id="summaryType" name="summaryType" required>
            <option value="">Choose an option</option>
            <option value="income" <?php if ($summaryType === "income") echo "selected"; ?>>Income</option>
            <option value="expenses" <?php if ($summaryType === "expenses") echo "selected"; ?>>Expenses</option>
            <option value="budget" <?php if ($summaryType === "budget") echo "selected"; ?>>Budget</option>
        </select>

        <button type="submit">View Summary</button>

    </form>

    <div id="summaryResult" class="summary-result">

        <?php if ($summaryType === "income"): ?>

            <h3>Income Summary</h3>
            <p>Total Income: $<?php echo number_format((float)$total, 2); ?></p>
            <p>Last Income Date:
                <?php echo $lastDate ? date("m/d/Y", strtotime($lastDate)) : "No income recorded"; ?>
            </p>

        <?php elseif ($summaryType === "expenses"): ?>

            <h3>Expenses Summary</h3>
            <p>Total Expenses: $<?php echo number_format((float)$total, 2); ?></p>
            <p>Last Expense Date:
                <?php echo $lastDate ? date("m/d/Y", strtotime($lastDate)) : "No expenses recorded"; ?>
            </p>

        <?php elseif ($summaryType === "budget"): ?>

            <h3>Budget Summary</h3>
            <p>Budget Amount: $<?php echo number_format((float)$total, 2); ?></p>

        <?php else: ?>

            <p>Your financial summary will appear here.</p>

        <?php endif; ?>

    </div>

    <a href="homepage.php" class="menu-button">Back to Homepage</a>

</div>

</body>
</html>
