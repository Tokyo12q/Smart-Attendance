<?php
include("../includes/db.php");

$passwords_to_check = ['admin123', 'teacher123', 'student123', 'test123', 'password'];

function check_passwords($conn, $table) {
    global $passwords_to_check;
    $result = mysqli_query($conn, "SELECT email, password FROM $table");
    if (!$result) return;
    while ($row = mysqli_fetch_assoc($result)) {
        $email = $row['email'];
        $hash = $row['password'];
        $found = false;
        foreach ($passwords_to_check as $p) {
            if (password_verify($p, $hash)) {
                echo "$table: $email / $p\n";
                $found = true;
                break;
            }
        }
        if (!$found) {
            echo "$table: $email / [unknown password]\n";
        }
    }
}

check_passwords($conn, 'admins');
check_passwords($conn, 'teachers');
check_passwords($conn, 'students');
?>
