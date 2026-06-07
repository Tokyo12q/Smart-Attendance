<?php
include("../includes/db.php");

echo "Hasing passwords for teachers...\n";
$teachers = mysqli_query($conn, "SELECT id, password FROM teachers");
while ($row = mysqli_fetch_assoc($teachers)) {
    if (password_get_info($row['password'])['algo'] == 0) { // Not hashed
        $hashed = password_hash($row['password'], PASSWORD_DEFAULT);
        $id = $row['id'];
        mysqli_query($conn, "UPDATE teachers SET password='$hashed' WHERE id=$id");
        echo "Updated teacher ID: $id\n";
    }
}

echo "Hasing passwords for students...\n";
$students = mysqli_query($conn, "SELECT id, password FROM students");
while ($row = mysqli_fetch_assoc($students)) {
    if (password_get_info($row['password'])['algo'] == 0) { // Not hashed
        $hashed = password_hash($row['password'], PASSWORD_DEFAULT);
        $id = $row['id'];
        mysqli_query($conn, "UPDATE students SET password='$hashed' WHERE id=$id");
        echo "Updated student ID: $id\n";
    }
}
echo "Done.\n";
?>
