<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['lent_id'])) {
    $lent_id = $_POST['lent_id'];
    $return_account_type = $_POST['return_account_type'];

    // Fetch the lent money record
    $stmt = $conn->prepare("SELECT * FROM lent_money WHERE id = :lent_id AND user_id = :user_id");
    $stmt->bindParam(':lent_id', $lent_id);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $lent = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($lent && $lent['status'] == 'Lent') {
        // Add the amount back to the selected wallet
        $stmt = $conn->prepare("UPDATE accounts SET balance = balance + :amount WHERE user_id = :user_id AND account_type = :account_type");
        $stmt->bindParam(':amount', $lent['amount']);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':account_type', $return_account_type);
        $stmt->execute();

        // Mark the lent money as returned
        $stmt = $conn->prepare("UPDATE lent_money SET status = 'Returned' WHERE id = :lent_id");
        $stmt->bindParam(':lent_id', $lent_id);
        $stmt->execute();

        // Redirect to dashboard with success message
        $_SESSION['message'] = "Successfully returned {$lent['amount']} BDT to $return_account_type.";
        header("Location: dashboard.php");
        exit();
    } else {
        // Redirect to dashboard with error message
        $_SESSION['error'] = "Invalid request or money already returned.";
        header("Location: dashboard.php");
        exit();
    }
}
?>