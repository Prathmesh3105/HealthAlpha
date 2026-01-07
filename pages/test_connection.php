<?php
include 'config.php';
echo "✅ Database healthalpha connected successfully!<br>";

// Test song table
$result = $conn->query("SHOW TABLES LIKE 'song'");
if ($result->num_rows > 0) {
    echo "✅ Song table exists!";
} else {
    echo "❌ Song table not found. Create it first.";
}
$conn->close();
?>
