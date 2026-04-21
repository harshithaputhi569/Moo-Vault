<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: user_dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];
$booking_date = $_POST['booking_date'];

$sql = "INSERT INTO bookings (user_id, product_id, quantity, booking_date)
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiis", $user_id, $product_id, $quantity, $booking_date);

if ($stmt->execute()) {
    $booking_id = $stmt->insert_id;

    // 🔁 REDIRECT TO ADDRESS PAGE
    header("Location: enter_address.php?booking_id=" . $booking_id);
    exit();
} else {
    echo "Database Error: " . $stmt->error;
}
