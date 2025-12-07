<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['borrowed_id']) && isset($_POST['repay_account_type'])) {
    $borrowed_id = $_POST['borrowed_id'];
    $repay_account_type = $_POST['repay_account_type'];

    // Fetch the borrowed money record
    $stmt = $conn->prepare("SELECT * FROM borrowed_money WHERE id = :borrowed_id AND user_id = :user_id");
    $stmt->bindParam(':borrowed_id', $borrowed_id);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $borrowed = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($borrowed) {
        // Check if the account has sufficient balance
        $stmt = $conn->prepare("SELECT balance FROM accounts WHERE user_id = :user_id AND account_type = :account_type");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':account_type', $repay_account_type);
        $stmt->execute();
        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($account && $account['balance'] >= $borrowed['amount']) {
            // Start transaction
            $conn->beginTransaction();

            try {
                // Deduct the amount from the repayment account
                $stmt = $conn->prepare("UPDATE accounts SET balance = balance - :amount WHERE user_id = :user_id AND account_type = :account_type");
                $stmt->bindParam(':amount', $borrowed['amount']);
                $stmt->bindParam(':user_id', $user_id);
                $stmt->bindParam(':account_type', $repay_account_type);
                $stmt->execute();

                // Update the borrowed_money record status
                $stmt = $conn->prepare("UPDATE borrowed_money SET status = 'Repaid' WHERE id = :borrowed_id");
                $stmt->bindParam(':borrowed_id', $borrowed_id);
                $stmt->execute();

                $conn->commit();
                $_SESSION['message'] = "Borrowed money repaid successfully!";
            } catch (Exception $e) {
                $conn->rollBack();
                $_SESSION['error'] = "An error occurred while repaying the borrowed money.";
            }
        } else {
            $_SESSION['error'] = "Insufficient balance in the selected account.";
        }
    } else {
        $_SESSION['error'] = "Invalid borrowed money record.";
    }
} else {
    $_SESSION['error'] = "Invalid request.";
}

header("Location: dashboard.php");
exit();

