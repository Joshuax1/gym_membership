<?php
require_once 'config/database.php';

// Add columns if they don't exist
$sql = "ALTER TABLE packages 
        ADD COLUMN IF NOT EXISTS gambar VARCHAR(255) DEFAULT NULL,
        ADD COLUMN IF NOT EXISTS video VARCHAR(255) DEFAULT NULL";

if ($conn->query($sql) === TRUE) {
    echo "Table packages updated successfully";
} else {
    echo "Error updating table: " . $conn->error;
}
?>
