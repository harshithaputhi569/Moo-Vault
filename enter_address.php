<?php
session_start();
include("db.php");

// Check login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

// Check booking ID
if (!isset($_GET['booking_id'])) {
    die("Booking ID not found.");
}

$booking_id = $_GET['booking_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Enter Delivery Address</title>

<style>
body {
    background: url("images/milkor.webp") no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    margin: 0;

    display: flex;
    align-items: center;
    justify-content: center;
    font-family: Arial, sans-serif;
}

/* Card */
.container {
    width: 420px;
    background-color: #ffffff;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Heading */
.container h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

/* Labels */
label {
    display: block;
    margin-top: 14px;
    font-weight: 600;
    color: #444;
}

/* Inputs */
input,
textarea {
    width: 100%;
    padding: 10px 12px;
    margin-top: 6px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    box-sizing: border-box;
}

/* Textarea height */
textarea {
    height: 90px;
    resize: none;
}

/* Button */
button {
    margin-top: 20px;
    padding: 12px;
    background-color: rgba(196, 127, 8, 0.92);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s ease;
}

button:hover {
    background-color: rgba(160, 100, 5, 0.95);
}
</style>
</head>

<body>

<div class="container">
    <h2>Enter Delivery Address</h2>

    <form action="save_address.php" method="POST">
        <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">

        <label>Full Address</label>
        <textarea name="address" required></textarea>

        <label>City</label>
        <input type="text" name="city" required>

        <label>Pincode</label>
        <input type="text" name="pincode" required>

        <label>Phone Number</label>
        <input type="text" name="phone" required>

        <button type="submit">Confirm Address</button>
    </form>
</div>

</body>
</html>
