<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $account_type = $_POST['account_type'];
    $amount = $_POST['amount'];
    $category = $_POST['category'];

    // Deduct the amount from the selected account
    $stmt = $conn->prepare("UPDATE accounts SET balance = balance - :amount WHERE user_id = :user_id AND account_type = :account_type");
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':account_type', $account_type);
    $stmt->execute();

    // Add the transaction record
    $stmt = $conn->prepare("INSERT INTO transactions (user_id, account_type, amount, category) VALUES (:user_id, :account_type, :amount, :category)");
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':account_type', $account_type);
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':category', $category);
    $stmt->execute();

    // Redirect to dashboard with success message
    $_SESSION['message'] = "Expense added successfully.";
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Expense</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: rgba(255, 255, 255, 0.9);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 500px;
        }
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .form-label {
            color: #333;
            font-weight: 500;
        }
        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #ddd;
            padding: 0.75rem;
            margin-bottom: 1rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 5px rgba(106, 17, 203, 0.5);
        }
        .btn-custom {
            background: #6a11cb;
            color: #fff;
            border: none;
            padding: 0.75rem;
            border-radius: 10px;
            font-size: 1rem;
            transition: background 0.3s ease;
        }
        .btn-custom:hover {
            background: #2575fc;
        }
        .btn-back {
            background: #6a11cb;
            color: #fff;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-size: 0.9rem;
            transition: background 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-top: 1rem;
        }
        .btn-back:hover {
            background: #2575fc;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add Expense</h2>
        <form method="POST" action="expenses.php">
            <div class="mb-3">
                <label for="account_type" class="form-label">Account</label>
                <select class="form-select" id="account_type" name="account_type" required>
                    <option value="Cash">Cash</option>
                    <option value="bKash">bKash</option>
                    <option value="Nagad">Nagad</option>
                    <option value="Bank">Bank</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="amount" class="form-label">Amount (BDT)</label>
                <input type="number" class="form-control" id="amount" name="amount" step="0.01" required>
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <select class="form-select" id="category" name="category" required>
                    <option value="Lunch">Lunch</option>
                    <option value="Breakfast">Breakfast</option>
                    <option value="Transport">Transport</option>
                    <option value="Shopping">Shopping</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <button type="submit" class="btn btn-custom w-100">Add Expense</button>
            <a href="dashboard.php" class="btn btn-back w-100 text-center">Back to Dashboard</a>
        </form>
    </div>
</body>
</html>