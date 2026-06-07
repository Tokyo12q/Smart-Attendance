<?php
include("../includes/db.php");

$query = "ALTER TABLE sessions ADD COLUMN latitude DECIMAL(10, 8) DEFAULT NULL, ADD COLUMN longitude DECIMAL(11, 8) DEFAULT NULL";
if (mysqli_query($conn, $query)) {
    echo "Sessions table updated with GPS columns.\n";
} else {
    echo "Error updating sessions table: " . mysqli_error($conn) . "\n";
}
?>
