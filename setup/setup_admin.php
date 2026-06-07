<?php
include("../includes/db.php");

$sql = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)";

if (mysqli_query($conn, $sql)) {
    echo "Admin table created successfully.<br>";
    
    // Create default admin: admin@system.com / admin123
    $name = "Super Admin";
    $email = "admin@system.com";
    $pass = password_hash("admin123", PASSWORD_DEFAULT);
    
    $check = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email'");
    if (mysqli_num_rows($check) == 0) {
        $stmt = $conn->prepare("INSERT INTO admins (full_name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $pass);
        $stmt->execute();
        echo "Default Admin created: <b>admin@system.com</b> / <b>admin123</b>";
    }
}
?>
