<?php
require_once "auth.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_POST["amount"]) || !isset($_POST["income-date"])) {
        $message = "No income was submitted.";
    } else {
        $user_id = $_SESSION["user_id"];
        $amount = $_POST["amount"];
        $date = $_POST["income-date"];

        $validDate = DateTime::createFromFormat("!Y-m-d", $date);

        if (!preg_match("/^[0-9]+$/", (string)$user_id)
            || !preg_match("/^[0-9]+(\.[0-9]{1,2})?$/", (string)$amount)
            || (float)$amount <= 0
            || (float)$amount > 99999999.99
            || !$validDate
            || $validDate->format("Y-m-d") !== $date) {

            $message = "Please enter valid information.";

        } else {

            require_once "db.php";

            $sql = "INSERT INTO income (user_id, amount, income_date)
                    VALUES (?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            if (!$stmt) {
                $message = "Error preparing database query.";
            } else {
                mysqli_stmt_bind_param($stmt, "ids", $user_id, $amount, $date);

                if (mysqli_stmt_execute($stmt)) {
                    $message = "Your income has been saved.";
                } else {
                    $message = "Error saving income.";
                }

                mysqli_stmt_close($stmt);
            }

            mysqli_close($conn);
        }
    }
}

echo "<p>" . htmlspecialchars($message) . "</p";
echo '<a href="addincome.html>Add More Income</a><br>';
echo '<a href="homepage.php"> Back to Homepage</a>';
?>
