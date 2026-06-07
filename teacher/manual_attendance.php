<?php
include("../includes/db.php");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../index.php");
    exit();
}
include("../includes/header.php");

$teacher_id = $_SESSION['user_id'];
$message = "";

if (isset($_POST['mark_present'])) {
    $student_id = $_POST['student_id'];
    $session_id = $_POST['session_id'];
    $current_time = date("Y-m-d H:i:s");
    $stmt_check = $conn->prepare("SELECT * FROM attendance WHERE student_id = ? AND session_id = ?");
    $stmt_check->bind_param("ii", $student_id, $session_id);
    $stmt_check->execute();
    if ($stmt_check->get_result()->num_rows == 0) {
        $stmt_insert = $conn->prepare("INSERT INTO attendance (student_id, session_id, scan_time) VALUES (?, ?, ?)");
        $stmt_insert->bind_param("iis", $student_id, $session_id, $current_time);
        if ($stmt_insert->execute()) $message = "Success: Student record updated.";
    } else {
        $message = "Error: Attendance already exists.";
    }
}

$sessions_stmt = $conn->prepare("SELECT s.id, s.session_title, c.course_name FROM sessions s JOIN courses c ON s.course_id = c.id WHERE c.teacher_id = ? ORDER BY s.id DESC LIMIT 20");
$sessions_stmt->bind_param("i", $teacher_id);
$sessions_stmt->execute();
$sessions_list = $sessions_stmt->get_result();

$students_stmt = $conn->prepare("SELECT DISTINCT st.id, st.full_name, c.course_name FROM students st JOIN enrollments e ON st.id = e.student_id JOIN courses c ON e.course_id = c.id WHERE c.teacher_id = ?");
$students_stmt->bind_param("i", $teacher_id);
$students_stmt->execute();
$students_list = $students_stmt->get_result();
?>

<nav class="topbar">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
                <span class="text-lg font-bold text-white">Attendance<span class="text-gradient">Pro</span></span>
            </div>
            <a href="teacher_dashboard.php" class="btn-ghost text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Dashboard
            </a>
        </div>
    </div>
</nav>

<div class="relative z-10 max-w-xl mx-auto px-6 py-16 animate-in">
    <div class="text-center mb-10">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 shadow-lg shadow-indigo-500/20 mb-4">
            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
        </div>
        <h1 class="text-3xl font-black text-white tracking-tight">Manual Entry</h1>
        <p class="text-slate-400 font-medium">Record attendance for offline students.</p>
    </div>

    <?php if ($message) { ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: '<?php echo strpos($message, 'Success') !== false ? 'success' : 'error'; ?>',
                    title: '<?php echo strpos($message, 'Success') !== false ? 'Done!' : 'Error'; ?>',
                    text: '<?php echo addslashes($message); ?>',
                    confirmButtonColor: '#6366f1'
                });
            });
        </script>
    <?php } ?>

    <div class="glass p-8">
        <form method="POST" class="space-y-8">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Session</label>
                <select name="session_id" class="input-dark" required>
                    <option value="">-- Choose Session --</option>
                    <?php while($s = $sessions_list->fetch_assoc()) { ?>
                        <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['course_name'] . " - " . $s['session_title']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Student</label>
                <select name="student_id" class="input-dark" required>
                    <option value="">-- Select Student --</option>
                    <?php while($st = $students_list->fetch_assoc()) { ?>
                        <option value="<?php echo $st['id']; ?>"><?php echo htmlspecialchars($st['full_name'] . " (" . $st['course_name'] . ")"); ?></option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" name="mark_present" class="btn-glow w-full py-4 font-bold uppercase tracking-widest text-xs">Validate &amp; Record</button>
        </form>
    </div>
</div>
<?php include("../includes/footer.php"); ?>
