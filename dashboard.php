<?php
include("includes/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SESSION['role'] == 'teacher') {
    header("Location: teacher/teacher_dashboard.php");
    exit();
}

if ($_SESSION['role'] == 'student') {
    header("Location: student/student_dashboard.php");
    exit();
}

if ($_SESSION['role'] == 'admin') {
    header("Location: admin/admin_dashboard.php");
    exit();
}

header("Location: index.php");
exit();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body{
            font-family:Arial, sans-serif;
            background:#f9f9f9;
            padding:40px;
        }
        .box{
            max-width:600px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
            text-align:center;
        }
        a{
            display:inline-block;
            margin-top:20px;
            text-decoration:none;
            background:red;
            color:white;
            padding:10px 20px;
            border-radius:5px;
        }
    </style>
</head>
<body>

<div class="box">
    <h1>Welcome, <?php echo $_SESSION['full_name']; ?></h1>
    <h3>Role: <?php echo ucfirst($_SESSION['role']); ?></h3>
    <p>You have logged in successfully.</p>

    <a href="logout.php">Logout</a>
</div>

</body>
</html>