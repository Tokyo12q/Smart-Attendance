<?php
include("../includes/db.php");
$sql1 = "ALTER TABLE sessions ADD COLUMN latitude DECIMAL(10, 8) NULL";
$sql2 = "ALTER TABLE sessions ADD COLUMN longitude DECIMAL(11, 8) NULL";
if(mysqli_query($conn, $sql1)) echo "Lat added.\n"; else echo mysqli_error($conn) . "\n";
if(mysqli_query($conn, $sql2)) echo "Lon added.\n"; else echo mysqli_error($conn) . "\n";
echo "Done.";
?>
