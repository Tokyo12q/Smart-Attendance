<?php
include("../includes/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    exit("Access denied.");
}

if (isset($_GET['session_id'])) {
    $session_id = $_GET['session_id'];

    $stmt = $conn->prepare("SELECT st.full_name, a.scan_time 
                            FROM attendance a 
                            JOIN students st ON a.student_id = st.id 
                            WHERE a.session_id = ? 
                            ORDER BY a.scan_time DESC 
                            LIMIT 10");
    $stmt->bind_param("i", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $students = [];
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    echo json_encode($students);
}
?>
