<?php
require_once "auth.php";

$username = $_SESSION["username"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage - Budget Planner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Budget Planner</h1>
    <h2>Main Menu</h2>

    <p>Welcome, <?php echo htmlspecialchars($username, ENT_QUOTES, "UTF-8"); ?>!</p>
    <p>Select an option below to manage your finances.</p>

    <a href="addincome.html" class="menu-button">
        Add Income
    </a>

    <a href="addexpense.php" class="menu-button">
        Add Expense
    </a>

    <a href="createbudget.php" class="menu-button">
        Create Budget
    </a>

    <a href="summary.php" class="menu-button">
        View Summary
    </a>

    <a href="logout.php" class="menu-button logout-button">
        Logout
    </a>

</div>

</body>
</html>
