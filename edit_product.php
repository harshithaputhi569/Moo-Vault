<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "Hari@$311", "milk_delivery");
if ($conn->connect_error) {
    die("Connection failed");
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM milk_products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Product</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(to right, #e8f5e9, #f1f8e9);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .update-box {
            background: #ffffff;
            width: 420px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2e7d32;
        }

        label {
            font-weight: 600;
            display: block;
            margin-top: 15px;
            color: #333;
        }

        small {
            color: #666;
            font-size: 12px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        input:focus {
            border-color: #4CAF50;
            outline: none;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 12px;
            background: #4CAF50;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background: #43a047;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #555;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="update-box">
    <h2>Update Product</h2>

    <form action="update_product.php" method="POST">
        <input type="hidden" name="id" value="<?= $product['id'] ?>">

        <!-- Product Name -->
        <label>Product Name</label>
        <small>Change name if branding or product type changes</small>
        <input type="text" name="name" value="<?= $product['name'] ?>" required>

        <!-- Description -->
        <label>Product Description</label>
        <small>Update based on quality, freshness, or source</small>
        <input type="text" name="description" value="<?= $product['description'] ?>" required>

        <!-- Price -->
        <label>Price (₹ per litre)</label>
        <small>Modify based on market or environmental cost changes</small>
        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>

        <!-- Quantity -->
        <label>Available Quantity (Litres)</label>
        <small>Adjust based on stock or milk availability</small>
        <input type="number" name="quantity" value="<?= $product['quantity'] ?>" required>

        <!-- Image -->
        <label>Product Image URL</label>
        <small>Update image if packaging or branding changes</small>
        <input type="text" name="image_url" value="<?= $product['image_url'] ?>" required>

        <button type="submit">Update Product</button>
    </form>

    <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

</body>
</html>
