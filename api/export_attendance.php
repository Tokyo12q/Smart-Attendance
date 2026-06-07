<?php
include("../includes/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    exit("Access denied.");
}

$teacher_id = $_SESSION['user_id'];

/* Fetch attendance records for courses owned by this teacher */
$query = "SELECT 
            s.session_title, 
            c.course_name, 
            st.full_name AS student_name, 
            a.scan_time, 
            'Present' AS status
          FROM attendance a
          JOIN sessions s ON a.session_id = s.id
          JOIN courses c ON s.course_id = c.id
          JOIN students st ON a.student_id = st.id
          WHERE c.teacher_id = '$teacher_id'
          ORDER BY a.scan_time DESC";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $delimiter = ",";
    $filename = "attendance_report_" . date('Y-m-d') . ".csv";

    // Create a file pointer
    $f = fopen('php://memory', 'w');

    // Set column headers
    $fields = array('Session Title', 'Course Name', 'Student Name', 'Scan Time', 'Status');
    fputcsv($f, $fields, $delimiter);

    // Output each row of the data, format line as csv and write to file pointer
    while($row = mysqli_fetch_assoc($result)) {
        $lineData = array($row['session_title'], $row['course_name'], $row['student_name'], $row['scan_time'], $row['status']);
        fputcsv($f, $lineData, $delimiter);
    }

    // Move back to beginning of file
    fseek($f, 0);

    // Set headers to download file rather than displayed
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '";');

    // Output all remaining data on a file pointer
    fpassthru($f);
}
exit;
?>
