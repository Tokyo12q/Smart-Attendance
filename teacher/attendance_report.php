<?php
include("../includes/db.php");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../index.php");
    exit();
}
include("../includes/header.php");

$teacher_id = $_SESSION['user_id'];
$course_filter = $_GET['course_id'] ?? '';
$search_query = $_GET['search'] ?? '';

$courses_stmt = $conn->prepare("SELECT id, course_name FROM courses WHERE teacher_id = ?");
$courses_stmt->bind_param("i", $teacher_id);
$courses_stmt->execute();
$courses_list = $courses_stmt->get_result();

$query_str = "SELECT s.session_title, c.course_name, st.full_name AS student_name, a.scan_time, 'Present' AS status FROM attendance a JOIN sessions s ON a.session_id = s.id JOIN courses c ON s.course_id = c.id JOIN students st ON a.student_id = st.id WHERE c.teacher_id = ?";
if (!empty($course_filter)) $query_str .= " AND c.id = " . (int)$course_filter;
if (!empty($search_query)) $query_str .= " AND (st.full_name LIKE ? OR s.session_title LIKE ?)";
$query_str .= " ORDER BY a.scan_time DESC";

$stmt = $conn->prepare($query_str);
if (!empty($search_query)) {
    $search_param = "%$search_query%";
    $stmt->bind_param("iss", $teacher_id, $search_param, $search_param);
} else {
    $stmt->bind_param("i", $teacher_id);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<nav class="topbar">
    <div class="max-w-[1400px] mx-auto px-6">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
                <span class="text-lg font-bold text-white">Attendance<span class="text-gradient">Pro</span></span>
            </div>
            <div class="flex items-center gap-3">
                <a href="../api/export_attendance.php" class="btn-glow text-sm px-5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Export
                </a>
                <a href="teacher_dashboard.php" class="btn-ghost text-sm">Dashboard</a>
            </div>
        </div>
    </div>
</nav>

<div class="relative z-10 max-w-[1400px] mx-auto px-6 py-12 animate-in">
    <div class="mb-10">
        <p class="text-sm font-bold text-indigo-400 uppercase tracking-widest mb-2">Analytics</p>
        <h1 class="text-3xl font-black text-white tracking-tight">Attendance Report</h1>
        <p class="text-slate-400 font-medium">In-depth analysis of class participation.</p>
    </div>

    <!-- Filter bar -->
    <div class="glass p-6 mb-10 animate-in delay-1">
        <form method="GET" class="flex flex-wrap items-end gap-5">
            <div class="flex-1 min-w-[240px]">
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Course</label>
                <select name="course_id" class="input-dark">
                    <option value="">All Courses</option>
                    <?php while($c = $courses_list->fetch_assoc()) { ?>
                        <option value="<?php echo $c['id']; ?>" <?php if($course_filter == $c['id']) echo 'selected'; ?>><?php echo htmlspecialchars($c['course_name']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="flex-[2] min-w-[300px]">
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Search</label>
                <input type="text" name="search" class="input-dark" placeholder="Search by student or session..." value="<?php echo htmlspecialchars($search_query); ?>">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-glow px-8">Apply</button>
                <a href="attendance_report.php" class="btn-ghost px-6">Reset</a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="glass overflow-hidden animate-in delay-2" style="padding:0;">
        <table class="w-full text-left">
            <thead>
                <tr style="background:rgba(255,255,255,0.03);border-bottom:1px solid rgba(255,255,255,0.06);">
                    <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Course</th>
                    <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Session</th>
                    <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Student</th>
                    <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-center">Time</th>
                    <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-right">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr style="border-bottom:1px solid rgba(255,255,255,0.03);" class="hover:bg-indigo-500/5 transition-colors">
                        <td class="px-6 py-5 font-bold text-indigo-400 text-xs uppercase"><?php echo htmlspecialchars($row['course_name']); ?></td>
                        <td class="px-6 py-5 font-medium text-slate-400 text-sm"><?php echo htmlspecialchars($row['session_title']); ?></td>
                        <td class="px-6 py-5 font-bold text-white text-sm"><?php echo htmlspecialchars($row['student_name']); ?></td>
                        <td class="px-6 py-5 text-center font-mono text-xs text-slate-500"><?php echo $row['scan_time']; ?></td>
                        <td class="px-6 py-5 text-right">
                            <span class="badge-glow badge-success">Verified</span>
                        </td>
                    </tr>
                <?php } ?>
                <?php if ($result->num_rows == 0) { ?>
                    <tr><td colspan="5" class="px-6 py-32 text-center text-slate-600 font-medium text-lg">No data found.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php include("../includes/footer.php"); ?>
