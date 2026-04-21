<?php
session_start();

// Check if the user is logged in and has the admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html"); // Redirect to login if not logged in or not an admin
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "Hari@$311"; // Update if needed
$database = "milk_delivery";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle product deletion
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];

    // Delete product from the database
    $stmt = $conn->prepare("DELETE FROM milk_products WHERE id = ?");
    $stmt->bind_param("i", $product_id);

    if ($stmt->execute()) {
        echo "<script>alert('Product deleted successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "Error: Unable to delete product.";
    }

    $stmt->close();
}

$conn->close();
?>
