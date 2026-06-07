<?php
include("../includes/db.php");

echo "<div style='font-family:sans-serif; padding:20px;'>";
echo "<h1>System User Recovery</h1>";

// 1. List Teachers
echo "<h3>Teachers:</h3>";
$teachers = mysqli_query($conn, "SELECT email FROM teachers");
while ($row = mysqli_fetch_assoc($teachers)) {
    echo "• " . $row['email'] . "<br>";
}

// 2. List Students
echo "<h3>Students:</h3>";
$students = mysqli_query($conn, "SELECT email FROM students");
while ($row = mysqli_fetch_assoc($students)) {
    echo "• " . $row['email'] . "<br>";
}

// 3. Reset Tool
if (isset($_POST['reset'])) {
    $email = $_POST['email'];
    $new_pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    
    if ($role == 'teacher') {
        $stmt = $conn->prepare("UPDATE teachers SET password = ? WHERE email = ?");
    } else {
        $stmt = $conn->prepare("UPDATE students SET password = ? WHERE email = ?");
    }
    
    $stmt->bind_param("ss", $new_pass, $email);
    if ($stmt->execute()) {
        echo "<p style='color:green; font-weight:bold;'>Success! Password for $email updated.</p>";
    }
}

echo "<hr><h3>Reset Password:</h3>
<form method='POST'>
    Email: <input type='email' name='email' required><br><br>
    New Password: <input type='text' name='password' value='admin123' required><br><br>
    Role: <select name='role'><option value='teacher'>Teacher</option><option value='student'>Student</option></select><br><br>
    <button type='submit' name='reset'>Update Password</button>
</form>";
echo "</div>";
?>
