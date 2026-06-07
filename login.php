<?php
include("includes/db.php");

if (isset($_POST['login'])) {

    $role = trim($_POST['role']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($role == "teacher") {
        $stmt = $conn->prepare("SELECT * FROM teachers WHERE email = ?");
    } elseif ($role == "student") {
        $stmt = $conn->prepare("SELECT * FROM students WHERE email = ?");
    } elseif ($role == "admin") {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
    } else {
        $_SESSION['error'] = "Please select a valid role.";
        header("Location: index.php");
        exit();
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $role;

            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['error'] = "Invalid email or password.";
            header("Location: index.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Invalid email or password.";
        header("Location: index.php");
        exit();
    }

} else {
    header("Location: index.php");
    exit();
}
?>