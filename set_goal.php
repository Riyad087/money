<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['set_goal'])) {
        $goal_name = $_POST['goal_name'];
        $target_amount = $_POST['target_amount'];

        $stmt = $conn->prepare("INSERT INTO savings_goals (user_id, goal_name, target_amount, current_amount) VALUES (:user_id, :goal_name, :target_amount, 0)");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':goal_name', $goal_name);
        $stmt->bindParam(':target_amount', $target_amount);
        $stmt->execute();

        $_SESSION['message'] = "New savings goal added successfully!";
        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Savings Goal</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto mt-10 max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center">Set Savings Goal</h2>
        <form method="POST" action="set_goal.php" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
            <div class="mb-4">
                <label for="goal_name" class="block text-gray-700 text-sm font-bold mb-2">Goal Name</label>
                <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="goal_name" name="goal_name" required>
            </div>
            <div class="mb-6">
                <label for="target_amount" class="block text-gray-700 text-sm font-bold mb-2">Target Amount (BDT)</label>
                <input type="number" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="target_amount" name="target_amount" step="0.01" required>
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" name="set_goal" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Set Goal</button>
                <a href="dashboard.php" class="inline-block align-baseline font-bold text-sm text-purple-500 hover:text-purple-800">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>

