<?php
include("../includes/db.php");

echo "<div style='font-family:sans-serif; padding:40px; max-width:800px; margin:auto;'>";
echo "<h1 style='color:indigo;'>Command Center: Master Key</h1>";

// 1. Force Login as Admin
if (isset($_GET['force_admin'])) {
    $stmt = $conn->prepare("SELECT * FROM admins LIMIT 1");
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    
    if ($admin) {
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['full_name'] = $admin['full_name'];
        $_SESSION['role'] = 'admin';
        echo "<div style='padding:20px; background:emerald; color:white; border-radius:10px; margin-bottom:20px;'>
                ✅ Master Key Accepted. Session forced. <a href='../admin/admin_dashboard.php' style='color:white; font-weight:bold;'>Go to Dashboard</a>
              </div>";
    } else {
        echo "❌ No admins found in database. Run fix_admin.php first.";
    }
}

// 2. System Status Report
echo "<h3>System Status Report:</h3>";
echo "• Database Connection: " . ($conn ? "✅ Online" : "❌ Offline") . "<br>";

$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'admins'");
echo "• Admins Table: " . (mysqli_num_rows($check_table) > 0 ? "✅ Exists" : "❌ MISSING") . "<br>";

$check_user = mysqli_query($conn, "SELECT email FROM admins WHERE email='admin@system.com'");
echo "• Default User (admin@system.com): " . (mysqli_num_rows($check_user) > 0 ? "✅ Found" : "❌ NOT FOUND") . "<br>";

echo "<h3>Actions:</h3>";
echo "<a href='?force_admin=1' style='display:inline-block; padding:15px 30px; background:indigo; color:white; text-decoration:none; border-radius:10px; font-weight:bold;'>UNLOCK ADMIN DASHBOARD (Direct Bypass)</a>";
echo "<p style='margin-top:20px;'><a href='fix_admin.php' style='color:blue;'>Re-run Fix Script</a> | <a href='../index.php' style='color:blue;'>Go to Login</a></p>";
echo "</div>";
?>
