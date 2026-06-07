<?php
include("../includes/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    exit("Access denied.");
}

$student_id = $_SESSION['user_id'];

if (!isset($_POST['qr_token']) || empty($_POST['qr_token'])) {
    exit("Invalid QR code.");
}

$qr_token = $_POST['qr_token'];
$student_lat = isset($_POST['latitude']) ? $_POST['latitude'] : null;
$student_lon = isset($_POST['longitude']) ? $_POST['longitude'] : null;

$current_time = date("Y-m-d H:i:s");

/* Find session by QR token */
$stmt_session = $conn->prepare("SELECT * FROM sessions WHERE qr_token = ? AND status = 'active' LIMIT 1");
$stmt_session->bind_param("s", $qr_token);
$stmt_session->execute();
$session_query = $stmt_session->get_result();

if ($session_query->num_rows == 0) {
    exit("Invalid or inactive session.");
}

$session = $session_query->fetch_assoc();
$session_id = $session['id'];
$course_id = $session['course_id'];
$expires_at = $session['expires_at'];
$class_lat = $session['latitude'];
$class_lon = $session['longitude'];

/* GPS Distance Check (Haversine Formula) */
if ($class_lat && $class_lon) {
    if (!$student_lat || !$student_lon) {
        exit("Location data required.");
    }

    function getDistance($lat1, $lon1, $lat2, $lon2) {
        $earth_radius = 6371000; // in meters
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $earth_radius * $c;
    }

    $distance = getDistance($class_lat, $class_lon, $student_lat, $student_lon);
    
    if ($distance > 50) { // Allowed 50 meters
        exit("You are too far from the classroom. Distance: " . round($distance) . "m");
    }
}

/* Check expiration */
if ($current_time > $expires_at) {
    exit("This QR code has expired.");
}

/* Check student enrolled in this course */
$stmt_enroll = $conn->prepare("SELECT * FROM enrollments WHERE student_id = ? AND course_id = ? LIMIT 1");
$stmt_enroll->bind_param("ii", $student_id, $course_id);
$stmt_enroll->execute();
$enroll_query = $stmt_enroll->get_result();

if ($enroll_query->num_rows == 0) {
    exit("You are not enrolled in this course.");
}

/* Check duplicate attendance */
$stmt_check = $conn->prepare("SELECT * FROM attendance WHERE student_id = ? AND session_id = ? LIMIT 1");
$stmt_check->bind_param("ii", $student_id, $session_id);
$stmt_check->execute();
$check_attendance = $stmt_check->get_result();

if ($check_attendance->num_rows > 0) {
    exit("Attendance already recorded.");
}

/* Save attendance */
$stmt_insert = $conn->prepare("INSERT INTO attendance (student_id, session_id, scan_time) VALUES (?, ?, ?)");
$stmt_insert->bind_param("iis", $student_id, $session_id, $current_time);

if ($stmt_insert->execute()) {
    echo "Attendance marked successfully.";
} else {
    echo "Error saving attendance.";
}
?>
