<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Successful</title>

<style>
/* Page background */
body {
    margin: 0;
    height: 100vh;
    font-family: "Segoe UI", Arial, sans-serif;
    background: url("images/milk.jpg") no-repeat center center fixed;
    background-size: cover;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Overlay for readability */
.overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.65);
}

/* Success card */
.success-card {
    position: relative;
    background: #ffffff;
    width: 420px;
    padding: 35px 30px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 12px 35px rgba(0,0,0,0.2);
    animation: fadeIn 0.6s ease-in-out;
}

/* Title */
.success-card h1 {
    color: #28a745;
    margin-bottom: 15px;
    font-size: 26px;
}

/* Text */
.success-card p {
    font-size: 16px;
    color: #444;
    margin: 8px 0;
}

/* Button */
.success-card a {
    display: inline-block;
    margin-top: 25px;
    padding: 12px 26px;
    background: #0d6efd;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.success-card a:hover {
    background: #084298;
    transform: translateY(-2px);
}

/* Animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>

<body>

<div class="overlay"></div>

<div class="success-card">
    <h1>Order Placed Successfully! 🎉</h1>
    <p>Your delivery details have been saved.</p>
    <p>Thank you for choosing <b>MooVault</b> 🥛</p>

    <a href="user_dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
