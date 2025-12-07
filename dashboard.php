<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Function to reset account balance
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reset_account'])) {
    try {
        $conn->beginTransaction();
        
        // Reset accounts table
        $stmt = $conn->prepare("UPDATE accounts SET balance = 0 WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        // Clear transactions but keep user login
        $stmt = $conn->prepare("DELETE FROM transactions WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        // Clear lent money records
        $stmt = $conn->prepare("DELETE FROM lent_money WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        // Clear borrowed money records
        $stmt = $conn->prepare("DELETE FROM borrowed_money WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        // Clear savings goals
        $stmt = $conn->prepare("DELETE FROM savings_goals WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        $conn->commit();
        $_SESSION['message'] = "Account data has been reset successfully!";
    } catch (Exception $e) {
        $conn->rollBack();
        $_SESSION['error'] = "Error resetting account data: " . $e->getMessage();
    }
    
    header("Location: dashboard.php");
    exit();
}

// Fetch user profile information
$stmt = $conn->prepare("SELECT * FROM users WHERE id = :user_id");
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch account balances
$stmt = $conn->prepare("SELECT * FROM accounts WHERE user_id = :user_id");
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$accounts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch total expenses
$stmt = $conn->prepare("SELECT SUM(amount) as total_expenses FROM transactions WHERE user_id = :user_id AND amount < 0");
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$total_expenses = $stmt->fetch(PDO::FETCH_ASSOC)['total_expenses'];

// Fetch savings goals
$stmt = $conn->prepare("SELECT * FROM savings_goals WHERE user_id = :user_id");
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$savings_goals = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch lent money records
$stmt = $conn->prepare("SELECT * FROM lent_money WHERE user_id = :user_id ORDER BY lent_date DESC");
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$lent_money = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch borrowed money records
$stmt = $conn->prepare("SELECT * FROM borrowed_money WHERE user_id = :user_id ORDER BY borrowed_date DESC");
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$borrowed_money = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle adding money to accounts
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_money'])) {
    $account_type = $_POST['account_type'];
    $amount = $_POST['amount'];
    $note = $_POST['note'] ?? ''; // New field for notes

    try {
        $conn->beginTransaction();
        
        // Update account balance
        $stmt = $conn->prepare("UPDATE accounts SET balance = balance + :amount WHERE user_id = :user_id AND account_type = :account_type");
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':account_type', $account_type);
        $stmt->execute();

        // Add transaction record with note
        $stmt = $conn->prepare("INSERT INTO transactions (user_id, account_type, amount, category, note, transaction_date) VALUES (:user_id, :account_type, :amount, 'Deposit', :note, NOW())");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':account_type', $account_type);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':note', $note);
        $stmt->execute();

        $conn->commit();
        $_SESSION['message'] = "Money added successfully!";
    } catch (Exception $e) {
        $conn->rollBack();
        $_SESSION['error'] = "Error adding money: " . $e->getMessage();
    }
    
    header("Location: dashboard.php");
    exit();
}

// Handle lending money to a friend
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['lend_money'])) {
    $friend_name = $_POST['friend_name'];
    $amount = $_POST['amount'];
    $account_type = $_POST['lend_account_type'];

    // Check if the account has sufficient balance
    $stmt = $conn->prepare("SELECT balance FROM accounts WHERE user_id = :user_id AND account_type = :account_type");
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':account_type', $account_type);
    $stmt->execute();
    $account = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($account && $account['balance'] >= $amount) {
        // Start transaction
        $conn->beginTransaction();

        try {
            // Deduct the amount from the account
            $stmt = $conn->prepare("UPDATE accounts SET balance = balance - :amount WHERE user_id = :user_id AND account_type = :account_type");
            $stmt->bindParam(':amount', $amount);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':account_type', $account_type);
            $stmt->execute();

            // Add record to lent_money table
            $stmt = $conn->prepare("INSERT INTO lent_money (user_id, friend_name, amount, account_type, lent_date, status) VALUES (:user_id, :friend_name, :amount, :account_type, NOW(), 'Lent')");
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':friend_name', $friend_name);
            $stmt->bindParam(':amount', $amount);
            $stmt->bindParam(':account_type', $account_type);
            $stmt->execute();

            $conn->commit();
            $_SESSION['message'] = "Money lent successfully!";
        } catch (Exception $e) {
            $conn->rollBack();
            $_SESSION['error'] = "An error occurred while lending money.";
        }
    } else {
        $_SESSION['error'] = "Insufficient balance in the selected account.";
    }

    header("Location: dashboard.php");
    exit();
}

// Handle borrowing money from a friend
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['borrow_money'])) {
    $friend_name = $_POST['borrow_friend_name'];
    $amount = $_POST['borrow_amount'];
    $account_type = $_POST['borrow_account_type'];

    // Start transaction
    $conn->beginTransaction();

    try {
        // Add the borrowed amount to the account
        $stmt = $conn->prepare("UPDATE accounts SET balance = balance + :amount WHERE user_id = :user_id AND account_type = :account_type");
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':account_type', $account_type);
        $stmt->execute();

        // Add record to borrowed_money table
        $stmt = $conn->prepare("INSERT INTO borrowed_money (user_id, friend_name, amount, account_type, borrowed_date, status) VALUES (:user_id, :friend_name, :amount, :account_type, NOW(), 'Borrowed')");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':friend_name', $friend_name);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':account_type', $account_type);
        $stmt->execute();

        $conn->commit();
        $_SESSION['message'] = "Money borrowed successfully!";
    } catch (Exception $e) {
        $conn->rollBack();
        $_SESSION['error'] = "An error occurred while borrowing money.";
    }

    header("Location: dashboard.php");
    exit();
}

// Handle completing or removing a goal
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['complete_goal']) || isset($_POST['remove_goal']))) {
    $goal_id = $_POST['goal_id'];
    
    if (isset($_POST['complete_goal'])) {
        $stmt = $conn->prepare("UPDATE savings_goals SET is_completed = 1 WHERE id = :goal_id AND user_id = :user_id");
        $message = "Goal completed successfully!";
    } else {
        $stmt = $conn->prepare("DELETE FROM savings_goals WHERE id = :goal_id AND user_id = :user_id");
        $message = "Goal removed successfully!";
    }
    
    $stmt->bindParam(':goal_id', $goal_id);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();

    $_SESSION['message'] = $message;
    header("Location: dashboard.php");
    exit();
}

// Handle updating goal progress
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_goal'])) {
    $goal_id = $_POST['goal_id'];
    $amount = $_POST['amount'];
    
    $stmt = $conn->prepare("UPDATE savings_goals SET current_amount = current_amount + :amount WHERE id = :goal_id AND user_id = :user_id");
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':goal_id', $goal_id);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();

    $_SESSION['message'] = "Goal progress updated successfully!";
    header("Location: dashboard.php");
    exit();
}

// Handle returning borrowed money
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['return_borrowed'])) {
    $borrowed_id = $_POST['borrowed_id'];
    $return_account_type = $_POST['return_account_type'];

    // Start transaction
    $conn->beginTransaction();

    try {
        // Get the borrowed amount
        $stmt = $conn->prepare("SELECT amount FROM borrowed_money WHERE id = :borrowed_id AND user_id = :user_id");
        $stmt->bindParam(':borrowed_id', $borrowed_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        $borrowed = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($borrowed) {
            $amount = $borrowed['amount'];

            // Deduct the amount from the account
            $stmt = $conn->prepare("UPDATE accounts SET balance = balance - :amount WHERE user_id = :user_id AND account_type = :account_type");
            $stmt->bindParam(':amount', $amount);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':account_type', $return_account_type);
            $stmt->execute();

            // Update the borrowed_money record
            $stmt = $conn->prepare("UPDATE borrowed_money SET status = 'Returned', return_date = NOW() WHERE id = :borrowed_id AND user_id = :user_id");
            $stmt->bindParam(':borrowed_id', $borrowed_id);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();

            $conn->commit();
            $_SESSION['message'] = "Borrowed money returned successfully!";
        } else {
            throw new Exception("Borrowed record not found.");
        }
    } catch (Exception $e) {
        $conn->rollBack();
        $_SESSION['error'] = "An error occurred while returning borrowed money.";
    }

    header("Location: dashboard.php");
    exit();
}

// Add function to remove lending/borrowing records
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['remove_record'])) {
    $record_id = $_POST['record_id'];
    $record_type = $_POST['record_type'];
    
    try {
        $table = ($record_type == 'lent') ? 'lent_money' : 'borrowed_money';
        $stmt = $conn->prepare("DELETE FROM $table WHERE id = :record_id AND user_id = :user_id");
        $stmt->bindParam(':record_id', $record_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        $_SESSION['message'] = "Record removed successfully!";
    } catch (Exception $e) {
        $_SESSION['error'] = "Error removing record: " . $e->getMessage();
    }
    
    header("Location: dashboard.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Money Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <nav class="bg-purple-600 text-white">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="#" class="text-xl font-bold">Money Management</a>
                <button id="menu-toggle" class="md:hidden">
                    <i class="fas fa-bars"></i>
                </button>
                <div id="menu" class="hidden md:flex md:items-center">
                    <a href="dashboard.php" class="block mt-4 md:inline-block md:mt-0 hover:text-purple-200 mr-6">
                        Dashboard
                    </a>
                    <a href="expenses.php" class="block mt-4 md:inline-block md:mt-0 hover:text-purple-200 mr-6">
                        Add Expense
                    </a>
                    <a href="history.php" class="block mt-4 md:inline-block md:mt-0 hover:text-purple-200 mr-6">
                        History
                    </a>
                    <a href="logout.php" class="block mt-4 md:inline-block md:mt-0 hover:text-purple-200">
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline"><?php echo $_SESSION['message']; ?></span>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline"><?php echo $_SESSION['error']; ?></span>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 fade-in">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-semibold mb-4">Profile Information</h2>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Joined:</strong> <?php echo date('d M Y', strtotime($user['created_at'])); ?></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-semibold mb-4">Financial Summary</h2>
                <p><strong>Total Expenses:</strong> <?php echo number_format($total_expenses ?? 0, 2); ?> BDT</p>
                <p><strong>Net Balance:</strong> 
                    <?php
                    $net_balance = 0;
                    foreach ($accounts as $account) {
                        $net_balance += $account['balance'];
                    }
                    echo number_format($net_balance, 2) . ' BDT';
                    ?>
                </p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-8 fade-in">
            <h2 class="text-2xl font-semibold mb-4">Account Management</h2>
            <div class="flex items-center justify-between">
                <div class="text-red-600">
                    <p class="mb-2"><strong>Warning:</strong> This will reset all your account data except login details.</p>
                </div>
                <form method="POST" action="dashboard.php" onsubmit="return confirm('Are you sure you want to reset all account data? This cannot be undone.');">
                    <button type="submit" name="reset_account" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-300">
                        Reset Account Data
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 fade-in">
            <?php
            $account_types = [
                'Cash' => ['icon' => 'fa-money-bill-wave', 'color' => 'text-green-500'],
                'bKash' => ['icon' => 'fa-mobile-alt', 'color' => 'text-pink-500'],
                'Nagad' => ['icon' => 'fa-wallet', 'color' => 'text-orange-500'],
                'Bank' => ['icon' => 'fa-university', 'color' => 'text-blue-500']
            ];
            foreach ($account_types as $type => $details):
                $balance = 0;
                foreach ($accounts as $account) {
                    if ($account['account_type'] == $type) {
                        $balance = $account['balance'];
                        break;
                    }
                }
            ?>
                <div class="bg-white rounded-lg shadow-md p-4 text-center">
                    <i class="fas <?php echo $details['icon']; ?> <?php echo $details['color']; ?> text-3xl mb-2"></i>
                    <h3 class="font-semibold"><?php echo $type; ?></h3>
                    <p class="text-lg"><?php echo number_format($balance, 2); ?> BDT</p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-8 fade-in">
            <h2 class="text-2xl font-semibold mb-4">Add Money to Account</h2>
            <form method="POST" action="dashboard.php" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label for="account_type" class="block text-sm font-medium text-gray-700 mb-2">Account Type</label>
                        <select name="account_type" id="account_type" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500" required>
                            <option value="Cash">Cash</option>
                            <option value="bKash">bKash</option>
                            <option value="Nagad">Nagad</option>
                            <option value="Bank">Bank</option>
                        </select>
                    </div>
                    <div>
                        <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
                        <input type="number" name="amount" id="amount" step="0.01" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500" placeholder="Enter amount" required>
                    </div>
                    <div>
                        <label for="note" class="block text-sm font-medium text-gray-700 mb-2">Note</label>
                        <input type="text" name="note" id="note" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500" placeholder="Add a note (optional)">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" name="add_money" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-300">
                            Add Money
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-8 fade-in">
            <h2 class="text-2xl font-semibold mb-4">Lend Money to Friend</h2>
            <form method="POST" action="dashboard.php" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label for="friend_name" class="block text-sm font-medium text-gray-700 mb-2">Friend's Name</label>
                        <input type="text" name="friend_name" id="friend_name" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500" placeholder="Enter friend's name" required>
                    </div>
                    <div>
                        <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
                        <input type="number" name="amount" id="amount" step="0.01" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500" placeholder="Enter amount" required>
                    </div>
                    <div>
                        <label for="lend_account_type" class="block text-sm font-medium text-gray-700 mb-2">From Account</label>
                        <select name="lend_account_type" id="lend_account_type" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500" required>
                            <option value="Cash">Cash</option>
                            <option value="bKash">bKash</option>
                            <option value="Nagad">Nagad</option>
                            <option value="Bank">Bank</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" name="lend_money" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-300">
                            Lend Money
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-8 fade-in">
            <h2 class="text-2xl font-semibold mb-4">Borrow Money from Friend</h2>
            <form method="POST" action="dashboard.php" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label for="borrow_friend_name" class="block text-sm font-medium text-gray-700 mb-2">Friend's Name</label>
                        <input type="text" name="borrow_friend_name" id="borrow_friend_name" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500" placeholder="Enter friend's name" required>
                    </div>
                    <div>
                        <label for="borrow_amount" class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
                        <input type="number" name="borrow_amount" id="borrow_amount" step="0.01" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500" placeholder="Enter amount" required>
                    </div>
                    <div>
                        <label for="borrow_account_type" class="block text-sm font-medium text-gray-700 mb-2">To Account</label>
                        <select name="borrow_account_type" id="borrow_account_type" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500" required>
                            <option value="Cash">Cash</option>
                            <option value="bKash">bKash</option>
                            <option value="Nagad">Nagad</option>
                            <option value="Bank">Bank</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" name="borrow_money" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-300">
                            Borrow Money
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6 fade-in">
                <h2 class="text-2xl font-semibold mb-4">Savings Goals</h2>
                <?php if (empty($savings_goals)): ?>
                    <p>No savings goals set yet.</p>
                    <a href="set_goal.php" class="mt-4 inline-block bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-300">
                        Add a Goal
                    </a>
                <?php else: ?>
                    <?php foreach ($savings_goals as $goal): ?>
                        <div class="mb-6 p-4 border rounded-lg <?php echo $goal['is_completed'] ? 'bg-green-100' : ''; ?>">
                            <h3 class="font-semibold"><?php echo htmlspecialchars($goal['goal_name']); ?></h3>
                            <div class="w-full bg-gray-200 rounded-full h-2.5 mb-4 dark:bg-gray-700">
                                <div class="bg-purple-600 h-2.5 rounded-full" style="width: <?php echo ($goal['current_amount'] / $goal['target_amount']) * 100; ?>%"></div>
                            </div>
                            <p><?php echo number_format($goal['current_amount'], 2); ?> BDT of <?php echo number_format($goal['target_amount'], 2); ?> BDT (<?php echo number_format(($goal['current_amount'] / $goal['target_amount']) * 100, 2); ?>%)</p>
                
                            <?php if (!$goal['is_completed']): ?>
                                <form method="POST" action="dashboard.php" class="mt-2">
                                    <input type="hidden" name="goal_id" value="<?php echo $goal['id']; ?>">
                                    <div class="flex items-center space-x-2">
                                        <input type="number" name="amount" step="0.01" class="flex-grow p-2 border rounded" placeholder="Enter amount" required>
                                        <button type="submit" name="update_goal" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                            Update Progress
                                        </button>
                                    </div>
                                </form>
                            <?php endif; ?>
                
                            <div class="mt-2 space-x-2">
                                <?php if (!$goal['is_completed']): ?>
                                    <form method="POST" action="dashboard.php" class="inline">
                                        <input type="hidden" name="goal_id" value="<?php echo $goal['id']; ?>">
                                        <button type="submit" name="complete_goal" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                            Complete Goal
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <form method="POST" action="dashboard.php" class="inline">
                                    <input type="hidden" name="goal_id" value="<?php echo $goal['id']; ?>">
                                    <button type="submit" name="remove_goal" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                        Remove Goal
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <a href="set_goal.php" class="mt-4 inline-block bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-300">
                        Add Another Goal
                    </a>
                <?php endif; ?>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 fade-in">
                <h2 class="text-2xl font-semibold mb-4">Lent Money to Friends</h2>
                <?php if (empty($lent_money)): ?>
                    <p>No money lent to friends yet.</p>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2">Friend's Name</th>
                                    <th class="px-4 py-2">Amount (BDT)</th>
                                    <th class="px-4 py-2">From Wallet</th>
                                    <th class="px-4 py-2">Date</th>
                                    <th class="px-4 py-2">Status</th>
                                    <th class="px-4 py-2">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lent_money as $lent): ?>
                                    <tr>
                                        <td class="border px-4 py-2"><?php echo htmlspecialchars($lent['friend_name']); ?></td>
                                        <td class="border px-4 py-2"><?php echo number_format($lent['amount'], 2); ?></td>
                                        <td class="border px-4 py-2"><?php echo htmlspecialchars($lent['account_type']); ?></td>
                                        <td class="border px-4 py-2"><?php echo date('d M Y', strtotime($lent['lent_date'])); ?></td>
                                        <td class="border px-4 py-2"><?php echo htmlspecialchars($lent['status']); ?></td>
                                        <td class="border px-4 py-2">
                                            <div class="flex space-x-2">
                                                <?php if ($lent['status'] == 'Lent'): ?>
                                                    <form method="POST" action="dashboard.php" class="inline-block">
                                                        <input type="hidden" name="lent_id" value="<?php echo $lent['id']; ?>">
                                                        <select name="return_account_type" class="p-1 border rounded mr-2" required>
                                                            <option value="Cash">Cash</option>
                                                            <option value="bKash">bKash</option>
                                                            <option value="Nagad">Nagad</option>
                                                            <option value="Bank">Bank</option>
                                                        </select>
                                                        <button type="submit" name="return_lent" class="bg-green-500 hover:bg-green-600 text-white font-bold py-1 px-2 rounded focus:outline-none focus:shadow-outline transition duration-300">
                                                            Return
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="POST" action="dashboard.php" class="inline-block" onsubmit="return confirm('Are you sure you want to remove this record?');">
                                                    <input type="hidden" name="record_id" value="<?php echo $lent['id']; ?>">
                                                    <input type="hidden" name="record_type" value="lent">
                                                    <button type="submit" name="remove_record" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-2 rounded focus:outline-none focus:shadow-outline transition duration-300">
                                                        Remove
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-8 fade-in">
            <h2 class="text-2xl font-semibold mb-4">Borrowed Money from Friends</h2>
            <?php if (empty($borrowed_money)): ?>
                <p>No money borrowed from friends yet.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th class="px-4 py-2">Friend's Name</th>
                                <th class="px-4 py-2">Amount (BDT)</th>
                                <th class="px-4 py-2">To Wallet</th>
                                <th class="px-4 py-2">Date</th>
                                <th class="px-4 py-2">Status</th>
                                <th class="px-4 py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($borrowed_money as $borrowed): ?>
                                <tr>
                                    <td class="border px-4 py-2"><?php echo htmlspecialchars($borrowed['friend_name']); ?></td>
                                    <td class="border px-4 py-2"><?php echo number_format($borrowed['amount'], 2); ?></td>
                                    <td class="border px-4 py-2"><?php echo htmlspecialchars($borrowed['account_type']); ?></td>
                                    <td class="border px-4 py-2"><?php echo date('d M Y', strtotime($borrowed['borrowed_date'])); ?></td>
                                    <td class="border px-4 py-2"><?php echo htmlspecialchars($borrowed['status']); ?></td>
                                    <td class="border px-4 py-2">
                                        <div class="flex space-x-2">
                                            <?php if ($borrowed['status'] == 'Borrowed'): ?>
                                                <form method="POST" action="dashboard.php" class="inline-block">
                                                    <input type="hidden" name="borrowed_id" value="<?php echo $borrowed['id']; ?>">
                                                    <select name="return_account_type" class="p-1 border rounded mr-2" required>
                                                        <option value="Cash">Cash</option>
                                                        <option value="bKash">bKash</option>
                                                        <option value="Nagad">Nagad</option>
                                                        <option value="Bank">Bank</option>
                                                    </select>
                                                    <button type="submit" name="return_borrowed" class="bg-green-500 hover:bg-green-600 text-white font-bold py-1 px-2 rounded focus:outline-none focus:shadow-outline transition duration-300">
                                                        Return
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            <form method="POST" action="dashboard.php" class="inline-block" onsubmit="return confirm('Are you sure you want to remove this record?');">
                                                <input type="hidden" name="record_id" value="<?php echo $borrowed['id']; ?>">
                                                <input type="hidden" name="record_type" value="borrowed">
                                                <button type="submit" name="remove_record" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-2 rounded focus:outline-none focus:shadow-outline transition duration-300">
                                                    Remove
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-8 fade-in">
            <h2 class="text-2xl font-semibold mb-4">Transaction History</h2>
            <?php
            // Fetch transaction history
            $stmt = $conn->prepare("SELECT * FROM transactions WHERE user_id = :user_id ORDER BY transaction_date DESC LIMIT 5");
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();
            $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($transactions)): ?>
                <p>No recent transactions found.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th class="px-4 py-2">Date</th>
                                <th class="px-4 py-2">Account</th>
                                <th class="px-4 py-2">Amount (BDT)</th>
                                <th class="px-4 py-2">Category</th>
                                <th class="px-4 py-2">Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $transaction): ?>
                                <tr>
                                    <td class="border px-4 py-2"><?php echo date('d M Y', strtotime($transaction['transaction_date'])); ?></td>
                                    <td class="border px-4 py-2"><?php echo htmlspecialchars($transaction['account_type']); ?></td>
                                    <td class="border px-4 py-2"><?php echo number_format($transaction['amount'], 2); ?></td>
                                    <td class="border px-4 py-2"><?php echo htmlspecialchars($transaction['category']); ?></td>
                                    <td class="border px-4 py-2"><?php echo htmlspecialchars($transaction['note'] ?? ''); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    <a href="history.php" class="text-purple-600 hover:text-purple-800 transition duration-300">View Full History</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="bg-purple-600 text-white py-4">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; <?php echo date('Y'); ?> Money Management. All rights & reserved Developed By Riyad.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.getElementById('menu-toggle');
            const menu = document.getElementById('menu');

            menuToggle.addEventListener('click', function() {
                menu.classList.toggle('hidden');
            });

            // Close menu when clicking outside
            document.addEventListener('click', function(event) {
                const isClickInside = menu.contains(event.target) || menuToggle.contains(event.target);
                if (!isClickInside && !menu.classList.contains('hidden')) {
                    menu.classList.add('hidden');
                }
            });

            // Ensure menu is visible on desktop
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 768) {
                    menu.classList.remove('hidden');
                } else {
                    menu.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>