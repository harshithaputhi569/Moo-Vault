<?php
require_once 'db.php';

// Rename orders table to bookings if it exists, or create bookings table
// First check if 'bookings' exists
$checkBookings = $conn->query("SHOW TABLES LIKE 'bookings'");
$checkOrders = $conn->query("SHOW TABLES LIKE 'orders'");

if ($checkBookings->num_rows == 0) {
    if ($checkOrders->num_rows > 0) {
        // Migration: Rename 'orders' to 'bookings'
        $sql = "RENAME TABLE orders TO bookings";
        if($conn->query($sql) === TRUE) {
            echo "Renamed 'orders' table to 'bookings'.<br>";
        } else {
             echo "Error renaming table: " . $conn->error . "<br>";
        }
    } else {
        // Create 'bookings' table from scratch
        $sql = "CREATE TABLE bookings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            product_id INT NOT NULL,
            quantity INT NOT NULL,
            booking_date DATETIME,
            status VARCHAR(50) DEFAULT 'Pending',
            address TEXT,
            ordered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        if($conn->query($sql) === TRUE) {
            echo "Created 'bookings' table.<br>";
        } else {
            echo "Error creating table: " . $conn->error . "<br>";
        }
    }
} else {
    echo "'bookings' table already exists.<br>";
}

// Ensure 'address' column exists in bookings
$cols = $conn->query("SHOW COLUMNS FROM bookings LIKE 'address'");
if ($cols->num_rows == 0) {
    $conn->query("ALTER TABLE bookings ADD COLUMN address TEXT");
    echo "Added 'address' column to bookings.<br>";
}

// Ensure 'booking_date' column exists in bookings
$cols = $conn->query("SHOW COLUMNS FROM bookings LIKE 'booking_date'");
if ($cols->num_rows == 0) {
    $conn->query("ALTER TABLE bookings ADD COLUMN booking_date DATETIME");
    echo "Added 'booking_date' column to bookings.<br>";
}

echo "Database migration complete.";
?>
