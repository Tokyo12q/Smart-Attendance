<?php
include("../includes/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    exit("Access denied.");
}

if (isset($_POST['session_id'])) {
    $session_id = $_POST['session_id'];
    $new_token = md5(uniqid(rand(), true));
    $new_expires = date("Y-m-d H:i:s", strtotime("+30 seconds")); // Token valid for 30s

    $stmt = $conn->prepare("UPDATE sessions SET qr_token = ?, expires_at = ? WHERE id = ?");
    $stmt->bind_param("ssi", $new_token, $new_expires, $session_id);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'token' => $new_token]);
    } else {
        echo json_encode(['status' => 'error']);
    }
}
?>
