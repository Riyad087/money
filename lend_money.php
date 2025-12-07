<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['lend_money'])) {
    $friend_name = $_POST['friend_name'];
    $amount = $_POST['amount'];
    $account_type = $_POST['account_type']; // Selected wallet (Cash, bKash, Nagad, Bank)

    // Check if the account exists for the user
    $stmt = $conn->prepare("SELECT * FROM accounts WHERE user_id = :user_id AND account_type = :account_type");
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':account_type', $account_type);
    $stmt->execute();
    $account = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($account && $account['balance'] >= $amount) {
        // Deduct the amount from the selected wallet
        $stmt = $conn->prepare("UPDATE accounts SET balance = balance - :amount WHERE user_id = :user_id AND account_type = :account_type");
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':account_type', $account_type);
        $stmt->execute();

        // Add the lent money record
        $stmt = $conn->prepare("INSERT INTO lent_money (user_id, friend_name, amount, account_type) VALUES (:user_id, :friend_name, :amount, :account_type)");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':friend_name', $friend_name);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':account_type', $account_type);
        $stmt->execute();

        // Add the transaction record
        $stmt = $conn->prepare("INSERT INTO transactions (user_id, account_type, amount, category) VALUES (:user_id, :account_type, :amount, 'Lend to Friend')");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':account_type', $account_type);
        $stmt->bindParam(':amount', $amount);
        $stmt->execute();

        // Redirect to dashboard with success message
        $_SESSION['message'] = "Successfully lent $amount BDT to $friend_name from $account_type.";
        header("Location: dashboard.php");
        exit();
    } else {
        // Redirect to dashboard with error message
        $_SESSION['error'] = "Insufficient balance in your $account_type account.";
        header("Location: dashboard.php");
        exit();
    }
}
?>