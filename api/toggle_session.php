<?php
include("../includes/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    exit(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
}

if (isset($_POST['action']) && isset($_POST['session_id'])) {
    $session_id = $_POST['session_id'];
    $action = $_POST['action'];
    $new_status = ($action === 'start') ? 'active' : 'closed';
    
    // If starting, we reset the expiry to 1 minute from now to ensure a fresh start
    if ($action === 'start') {
        $new_expires = date("Y-m-d H:i:s", strtotime("+1 minute"));
        $stmt = $conn->prepare("UPDATE sessions SET status = ?, expires_at = ? WHERE id = ?");
        $stmt->bind_param("ssi", $new_status, $new_expires, $session_id);
    } else {
        $stmt = $conn->prepare("UPDATE sessions SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $session_id);
    }

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'new_status' => $new_status]);
    } else {
        echo json_encode(['status' => 'error']);
    }
}
?>
