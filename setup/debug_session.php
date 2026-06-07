<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../includes/db.php");

echo "<div style='font-family:monospace; padding:20px; background:#1e1e1e; color:#d4d4d4; border-radius:10px; line-height:1.6;'>";
echo "<h1 style='color:#569cd6;'>Universal Login Debugger</h1>";

// 1. Session Check
echo "<h3>1. Session Status</h3>";
echo "Session Status: " . session_status() . " (2 = Active)<br>";
echo "Session ID: " . session_id() . "<br>";
echo "Current Session Data: "; print_r($_SESSION); echo "<br>";

// 2. Database Integrity
echo "<h3>2. Database Check</h3>";
$tables = ['admins', 'teachers', 'students'];
foreach ($tables as $t) {
    $res = mysqli_query($conn, "SHOW TABLES LIKE '$t'");
    if (mysqli_num_rows($res) > 0) {
        $count_res = mysqli_query($conn, "SELECT COUNT(*) as c FROM $t");
        $count = mysqli_fetch_assoc($count_res)['c'];
        echo "✅ Table <b style='color:#ce9178;'>$t</b> exists ($count users)<br>";
        
        // Show one sample user (masking password)
        $sample = mysqli_query($conn, "SELECT email, LENGTH(password) as plen FROM $t LIMIT 1");
        if ($row = mysqli_fetch_assoc($sample)) {
            echo "&nbsp;&nbsp;└ Sample: " . $row['email'] . " (Password Hash Length: " . $row['plen'] . ")<br>";
            if ($row['plen'] < 60) {
                echo "&nbsp;&nbsp;   <b style='color:#f44336;'>⚠️ WARNING: Hash is too short. Should be 60 characters.</b><br>";
            }
        }
    } else {
        echo "❌ Table <b style='color:#f44336;'>$t</b> is MISSING!<br>";
    }
}

// 3. Test Login Simulation
echo "<h3>3. Test Verification (Simulation)</h3>";
$test_pass = "admin123";
$hashed = password_hash($test_pass, PASSWORD_DEFAULT);
echo "Test Password: $test_pass<br>";
echo "Generated Hash: $hashed<br>";
if (password_verify($test_pass, $hashed)) {
    echo "✅ password_verify() is working correctly on this server.<br>";
} else {
    echo "❌ password_verify() FAILED. Check PHP version.<br>";
}

echo "<h3>Actions:</h3>";
echo "<a href='fix_admin.php' style='color:#569cd6;'>1. Re-run Admin Fix</a><br>";
echo "<a href='migrate_passwords.php' style='color:#569cd6;'>2. Re-hash Teacher/Student Passwords</a><br>";
echo "<a href='../index.php' style='color:#569cd6;'>3. Back to Login</a>";

echo "</div>";
?>
