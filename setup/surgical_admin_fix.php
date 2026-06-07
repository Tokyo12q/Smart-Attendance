<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("../includes/db.php");

echo "<div style='font-family:sans-serif; padding:30px; border:2px solid indigo; border-radius:15px; max-width:600px; margin:50px auto;'>";
echo "<h2 style='color:indigo; margin-top:0;'>Surgical Admin Fix</h2>";

// 1. Force Column Expansion (Fixes the 'cutoff' issue)
mysqli_query($conn, "ALTER TABLE admins MODIFY password VARCHAR(255) NOT NULL");
echo "✅ Password column expanded to 255 chars.<br>";

// 2. Wipe and Re-insert Admin
$email = "admin@system.com";
$pass_plain = "admin123";
$pass_hash = password_hash($pass_plain, PASSWORD_DEFAULT);
$name = "Super Admin";

mysqli_query($conn, "DELETE FROM admins WHERE email='$email'");
$stmt = $conn->prepare("INSERT INTO admins (full_name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $pass_hash);

if ($stmt->execute()) {
    echo "✅ Admin account re-created with clean hash.<br><br>";
    echo "<div style='background:#f9f9f9; padding:15px; border-radius:10px;'>";
    echo "<strong>Login Instructions:</strong><br>";
    echo "1. Go to Login Page<br>";
    echo "2. Select the <b style='color:indigo;'>Admin</b> role<br>";
    echo "3. Email: <code>admin@system.com</code><br>";
    echo "4. Password: <code>admin123</code><br>";
    echo "</div>";
} else {
    echo "❌ Error: " . $stmt->error . "<br>";
}

// 3. Test verification right here to be 100% sure
$check = mysqli_query($conn, "SELECT password FROM admins WHERE email='$email'");
$row = mysqli_fetch_assoc($check);
if (password_verify($pass_plain, $row['password'])) {
    echo "<br><span style='color:emerald; font-weight:bold;'>Verification Test: PASSED!</span> (The login logic WILL work now)";
} else {
    echo "<br><span style='color:red; font-weight:bold;'>Verification Test: FAILED!</span> (Check your database version)";
}

echo "<br><br><a href='../index.php' style='display:inline-block; padding:10px 20px; background:indigo; color:white; text-decoration:none; border-radius:8px;'>GO TO LOGIN</a>";
echo "</div>";
?>
