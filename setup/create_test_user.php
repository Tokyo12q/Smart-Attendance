<?php
include("../includes/db.php");
$name = "Test Student";
$email = "test@student.com";
$pass = password_hash("test123", PASSWORD_DEFAULT);

// Clean up
mysqli_query($conn, "DELETE FROM students WHERE email='$email'");

$stmt = $conn->prepare("INSERT INTO students (full_name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $pass);
if ($stmt->execute()) {
    echo "<h1>Fresh User Created</h1>";
    echo "Email: test@student.com<br>";
    echo "Password: test123<br>";
    echo "Role: Student<br>";
    echo "<a href='../index.php'>Try Login Now</a>";
}
?>
