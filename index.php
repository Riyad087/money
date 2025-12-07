<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Management - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #fff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            font-family: 'Arial', sans-serif;
            overflow: hidden;
        }
        .welcome-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 2.5rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1.5s ease-in-out;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            animation: slideIn 1s ease-in-out;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            animation: slideIn 1.2s ease-in-out;
        }
        .btn-custom {
            background: #2575fc;
            border: none;
            padding: 0.75rem 2rem;
            font-size: 1.1rem;
            margin: 0.5rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            animation: fadeInButtons 1.5s ease-in-out;
        }
        .btn-custom:hover {
            background: #6a11cb;
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        @keyframes fadeInButtons {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .background-shapes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 10s infinite ease-in-out;
        }
        .shape1 {
            width: 200px;
            height: 200px;
            top: 10%;
            left: 5%;
            animation-duration: 12s;
        }
        .shape2 {
            width: 150px;
            height: 150px;
            top: 60%;
            left: 80%;
            animation-duration: 15s;
        }
        .shape3 {
            width: 100px;
            height: 100px;
            top: 30%;
            left: 70%;
            animation-duration: 8s;
        }
        @keyframes float {
            0% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
            100% {
                transform: translateY(0) rotate(360deg);
            }
        }
    </style>
</head>
<body>
    <div class="background-shapes">
        <div class="shape shape1"></div>
        <div class="shape shape2"></div>
        <div class="shape shape3"></div>
    </div>
    <div class="welcome-box">
        <h1>Welcome to Student Money Management</h1>
        <p>Manage your money easily and efficiently.</p>
        <div>
            <a href="login.php" class="btn btn-custom">Login</a>
            <a href="signup.php" class="btn btn-custom">Signup</a>
        </div>
    </div>
</body>
</html>