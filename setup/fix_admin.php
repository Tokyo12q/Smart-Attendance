<?php
include("../includes/db.php");

echo "<div style='font-family:sans-serif; padding:40px;'>";
echo "<h1 style='color:indigo;'>Super Admin Fix Tool</h1>";

// 1. Ensure Table Exists
$sql = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)";
if (mysqli_query($conn, $sql)) {
    echo "✅ Step 1: Admin table is ready.<br>";
} else {
    echo "❌ Error creating table: " . mysqli_error($conn) . "<br>";
}

// 2. Create/Reset Admin Account
// Email: admin@system.com
// Password: admin123
$email = "admin@system.com";
$password = "admin123";
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$name = "Super Admin";

// Delete existing to be safe
mysqli_query($conn, "DELETE FROM admins WHERE email='$email'");

$stmt = $conn->prepare("INSERT INTO admins (full_name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $hashed_password);

if ($stmt->execute()) {
    echo "✅ Step 2: Admin account created/reset successfully.<br><br>";
    echo "<div style='background:#f3f4f6; padding:20px; border-radius:10px;'>";
    echo "<strong>Use these credentials:</strong><br>";
    echo "Role: <span style='color:indigo; font-weight:bold;'>Admin</span><br>";
    echo "Email: <code>admin@system.com</code><br>";
    echo "Password: <code>admin123</code>";
    echo "</div>";
} else {
    echo "❌ Error creating account: " . $stmt->error . "<br>";
}

echo "<br><a href='../index.php' style='display:inline-block; padding:10px 20px; background:indigo; color:white; text-decoration:none; border-radius:5px;'>Go to Login Page</a>";
echo "</div>";
?>
