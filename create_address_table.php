<?php
include 'db.php';

$sql = "CREATE TABLE IF NOT EXISTS delivery_address (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'delivery_address' created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>
