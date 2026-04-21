<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "Hari@$311", "milk_delivery");
if ($conn->connect_error) die("Connection failed");

$id = $_POST['id'];
$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];
$image_url = $_POST['image_url'];

$stmt = $conn->prepare(
    "UPDATE milk_products 
     SET name=?, description=?, price=?, quantity=?, image_url=?
     WHERE id=?"
);

$stmt->bind_param("ssdssi", $name, $description, $price, $quantity, $image_url, $id);

if ($stmt->execute()) {
    echo "<script>alert('Product updated successfully'); 
          window.location.href='admin_dashboard.php';</script>";
} else {
    echo "Update failed";
}

$conn->close();
?>
