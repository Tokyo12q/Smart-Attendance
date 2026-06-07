<?php
include("../includes/db.php");

$tables = ['teachers', 'students', 'courses', 'sessions', 'enrollments', 'attendance'];

foreach ($tables as $table) {
    echo "--- Table: $table ---\n";
    $result = mysqli_query($conn, "DESCRIBE $table");
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            print_r($row);
        }
    } else {
        echo "Table $table does not exist or error: " . mysqli_error($conn) . "\n";
    }
    echo "\n";
}
?>
