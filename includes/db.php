<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "smart_attendance";

// Connect to MySQL server first
$conn = mysqli_connect($host, $username, $password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 1. Create database if it does not exist
if (!mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$database`")) {
    die("Error creating database: " . mysqli_error($conn));
}

// 2. Select database
if (!mysqli_select_db($conn, $database)) {
    die("Error selecting database: " . mysqli_error($conn));
}

// 3. Create tables if they do not exist
$table_queries = [
    "admins" => "CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL
    )",
    "teachers" => "CREATE TABLE IF NOT EXISTS teachers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL
    )",
    "students" => "CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_code VARCHAR(50) UNIQUE NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL
    )",
    "courses" => "CREATE TABLE IF NOT EXISTS courses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        course_name VARCHAR(100) NOT NULL,
        course_code VARCHAR(50) UNIQUE NOT NULL,
        teacher_id INT NOT NULL,
        FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE
    )",
    "sessions" => "CREATE TABLE IF NOT EXISTS sessions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        course_id INT NOT NULL,
        session_title VARCHAR(100) NOT NULL,
        qr_token VARCHAR(255) NOT NULL,
        session_date DATE NOT NULL,
        start_time TIME NOT NULL,
        end_time TIME NOT NULL,
        expires_at DATETIME NOT NULL,
        status VARCHAR(20) DEFAULT 'active',
        latitude DECIMAL(10, 8) NULL,
        longitude DECIMAL(11, 8) NULL,
        FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
    )",
    "enrollments" => "CREATE TABLE IF NOT EXISTS enrollments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        course_id INT NOT NULL,
        FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
        FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
        UNIQUE KEY (student_id, course_id)
    )",
    "attendance" => "CREATE TABLE IF NOT EXISTS attendance (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        session_id INT NOT NULL,
        scan_time DATETIME NOT NULL,
        FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
        FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE,
        UNIQUE KEY (student_id, session_id)
    )"
];

foreach ($table_queries as $name => $query) {
    if (!mysqli_query($conn, $query)) {
        die("Error creating table $name: " . mysqli_error($conn));
    }
}

// 4. Seed default admin if table is empty
$admin_check = mysqli_query($conn, "SELECT id FROM admins LIMIT 1");
if ($admin_check && mysqli_num_rows($admin_check) == 0) {
    $admin_pass = password_hash("admin123", PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO admins (full_name, email, password) VALUES ('Super Admin', 'admin@system.com', '$admin_pass')");
}

// Seed default teacher if table is empty
$teacher_check = mysqli_query($conn, "SELECT id FROM teachers LIMIT 1");
if ($teacher_check && mysqli_num_rows($teacher_check) == 0) {
    $teacher_pass = password_hash("teacher123", PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO teachers (full_name, email, password) VALUES ('Dr. Sarah Jenkins', 'teacher@system.com', '$teacher_pass')");
}

// Seed default students if table is empty
$student_check = mysqli_query($conn, "SELECT id FROM students LIMIT 1");
if ($student_check && mysqli_num_rows($student_check) == 0) {
    $student1_pass = password_hash("student123", PASSWORD_DEFAULT);
    $student2_pass = password_hash("test123", PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO students (student_code, full_name, email, password) VALUES ('ST001', 'John Doe', 'student@system.com', '$student1_pass')");
    mysqli_query($conn, "INSERT INTO students (student_code, full_name, email, password) VALUES ('ST002', 'Test Student', 'test@student.com', '$student2_pass')");
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>