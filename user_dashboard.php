<?php
session_start();
include("db.php");

// Check if logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch products
$product_sql = "SELECT * FROM milk_products";
$result = $conn->query($product_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<style>
body {
    font-family: Arial, sans-serif;
    background:#f0f0f0;
}
.container {
    width:80%;
    margin:20px auto;
    background:white;
    padding:20px;
    border-radius:10px;
}
.product {
    display:flex;
    flex-wrap:wrap;
    justify-content:space-around;
}
.product-item {
    width:250px;
    background:#fff;
    margin:15px;
    padding:15px;
    border-radius:10px;
    box-shadow:0 4px 8px rgba(0,0,0,0.1);
    text-align:center;
}
.product-item img {
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:5px;
}
.book-button {
    background:#008CBA;
    color:white;
    border:none;
    padding:10px;
    width:100%;
    margin-top:10px;
    border-radius:5px;
    cursor:pointer;
}
.book-button:hover {
    background:#005f73;
}
.quantity-select,
.date-time-picker {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 10px;
    box-sizing: border-box; /* Fixes width calculation */
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
.logout-btn {
    background:#f44336;
    color:white;
    border:none;
    padding:10px;
    width:100%;
    margin-top:20px;
    border-radius:5px;
}
</style>
</head>

<body>
<div class="container">

<h1>Welcome, <?php echo $_SESSION['username']; ?> 👋</h1>

<h2>Milk Products</h2>

<div class="product">
<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
?>
    <div class="product-item">
        <img src="<?php echo $row['image_url']; ?>">
        <h3><?php echo $row['name']; ?></h3>
        <p><?php echo $row['description']; ?></p>
        <p><b>Price:</b> ₹<?php echo $row['price']; ?>/L</p>

        <form action="book_product.php" method="POST" onsubmit="alert('Form submitted');">

            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">

            <label>Select Date & Time</label>
            <input type="datetime-local" name="booking_date" class="date-time-picker" required>

            <label>Quantity</label>
            <select name="quantity" class="quantity-select" required>
                <option value="1">1 Liter</option>
                <option value="2">2 Liters</option>
                <option value="3">3 Liters</option>
            </select>

            <button type="submit" class="book-button">Buy Now</button>
        </form>
    </div>
<?php
    }
} else {
    echo "<p>No products available.</p>";
}
?>
</div>

<a href="logout.php"><button class="logout-btn">Logout</button></a>

</div>
</body>
</html>

<?php $conn->close(); ?>
