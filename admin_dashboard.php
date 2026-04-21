<?php
session_start();

// Check if the user is logged in and has the admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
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
if (isset($_POST['delete_product'])) {
    $product_id = $_POST['product_id'];

    $sql = "SELECT image_url FROM milk_products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    
    if ($product) {
        $image_path = $product['image_url'];

        // Only attempt to delete if it's a local file (not a URL)
        if (strpos($image_path, '://') === false && file_exists($image_path)) {
            unlink($image_path); 
        }

        // Delete associated bookings first
        $delete_bookings = "DELETE FROM bookings WHERE product_id = ?";
        $stmt_bookings = $conn->prepare($delete_bookings);
        $stmt_bookings->bind_param("i", $product_id);
        $stmt_bookings->execute();
        $stmt_bookings->close();

        // Now delete the product
        $delete_sql = "DELETE FROM milk_products WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $product_id);
        if ($delete_stmt->execute()) {
            echo "<script>alert('Product deleted successfully!'); window.location.href='admin_dashboard.php';</script>";
        } else {
            echo "<script>alert('Error deleting product.'); window.location.href='admin_dashboard.php';</script>";
        }
    }
}

// Handle feedback deletion
if (isset($_POST['delete_feedback'])) {
    $feedback_id = $_POST['feedback_id'];
    $delete_fb_sql = "DELETE FROM feedback WHERE id = ?";
    $stmt_fb = $conn->prepare($delete_fb_sql);
    $stmt_fb->bind_param("i", $feedback_id);
    
    if ($stmt_fb->execute()) {
        echo "<script>alert('Feedback deleted successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error deleting feedback.'); window.location.href='admin_dashboard.php';</script>";
    }
    $stmt_fb->close();
}

// Fetch all products
$sql = "SELECT * FROM milk_products";
$result = $conn->query($sql);

// Fetch all feedback
// Fetch all feedback
$feedback_sql = "SELECT * FROM feedback ORDER BY submitted_at DESC";
$feedback_result = $conn->query($feedback_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
        }

        .upload-btn {
            background-color: #008CBA;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            display: inline-block;
            margin: 10px;
        }

        .upload-btn:hover {
            background-color: #005f73;
        }

        .product {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
        }

        .product-item {
            background: white;
            padding: 15px;
            border-radius: 10px;
            width: 250px;
            margin: 15px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .product-item img {
            max-width: 100%;
            border-radius: 5px;
            height: 300px;
            width: 300px;
            object-fit: cover;
        }

        .delete-btn {
            background-color: #f44336;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        .delete-btn:hover {
            background-color: #d32f2f;
        }

        /* Feedback Table */
.feedback-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-size: 14px;
}

.feedback-table th,
.feedback-table td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: center;
}

.feedback-table th {
    background-color: #4CAF50;
    color: white;
}

.feedback-table tr:nth-child(even) {
    background-color: #f9f9f9;
}

.feedback-table tr:hover {
    background-color: #f1f1f1;
}

.rating {
    font-weight: bold;
    color: #ff9800;
}


        .feedback-section {
            margin-top: 30px;
        }

        .feedback-item {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .feedback-item h3 {
            margin: 0;
            color: #333;
        }

        .feedback-item p {
            color: #555;
        }

        .logout-btn {
            background-color: #f44336;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }

        .logout-btn:hover {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Welcome, <?php echo $_SESSION['username']; ?> (Admin) 🎉</h1>

        <a href="uploadMilkProduct.php" class="upload-btn">+ Add New Product</a>

        <h2>Milk Products</h2>
        <div class="product">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="product-item">';
                    echo '<img src="' . $row['image_url'] . '" alt="' . $row['name'] . '">';
                    echo '<h3>' . $row['name'] . '</h3>';
                    echo '<p>' . $row['description'] . '</p>';
                    echo '<p><strong>Price:</strong> $' . $row['price'] . '</p>';
                    echo '<p><strong>Quantity:</strong> ' . $row['quantity'] . ' Litres</p>';
                 echo '<a href="edit_product.php?id=' . $row['id'] . '" 
        style="display:inline-block;background:#4CAF50;color:white;
               padding:8px 12px;border-radius:5px;text-decoration:none;
               margin:5px;">Update</a>';

echo '<form action="" method="POST" style="display:inline;">';
echo '<input type="hidden" name="product_id" value="' . $row['id'] . '">';
echo '<button type="submit" class="delete-btn" name="delete_product">Delete</button>';
echo '</form>';

                    echo '</div>';
                }
            } else {
                echo "<p>No products available.</p>";
            }
            ?>
        </div>

  <div class="feedback-section">
    <h2>User Feedback</h2>

    <table class="feedback-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>User Name</th>
                <th>Email</th>
                <th>Rating</th>
                <th>Comments</th>
                <th>Submitted At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($feedback_result->num_rows > 0) {
                while ($fb = $feedback_result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>{$fb['id']}</td>";
                    echo "<td>{$fb['name']}</td>";
                    echo "<td>{$fb['email']}</td>";
                    echo "<td class='rating'>{$fb['rating']} ⭐</td>";
                    echo "<td>{$fb['message']}</td>";
                    echo "<td>{$fb['submitted_at']}</td>";
                    echo "<td>
                        <form action='' method='POST' style='display:inline;'>
                            <input type='hidden' name='feedback_id' value='{$fb['id']}'>
                            <button type='submit' class='delete-btn' name='delete_feedback' style='margin-top:0; padding:5px 10px; font-size:12px;'>Delete</button>
                        </form>
                    </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No feedback available</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>


        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

</body>
</html>

<?php $conn->close(); ?>
