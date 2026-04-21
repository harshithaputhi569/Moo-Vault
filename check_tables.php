<?php
require_once 'db.php';

echo "<h2>Tables in milk_delivery</h2>";
$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_array()) {
    $table = $row[0];
    echo "<h3>Table: $table</h3>";
    $cols = $conn->query("DESCRIBE $table");
    echo "<ul>";
    while ($col = $cols->fetch_assoc()) {
        echo "<li>" . $col['Field'] . " (" . $col['Type'] . ")</li>";
    }
    echo "</ul>";
}
?>
