<?php
include("../includes/db.php");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php");
    exit();
}
include("../includes/header.php");

$student_id = $_SESSION['user_id'];

$progress_query = "SELECT 
                        c.course_name, 
                        (SELECT COUNT(*) FROM sessions s WHERE s.course_id = c.id AND s.status = 'closed') as total_sessions,
                        (SELECT COUNT(*) FROM attendance a WHERE a.student_id = ? AND a.session_id IN (SELECT id FROM sessions WHERE course_id = c.id)) as attended_sessions
                    FROM courses c
                    JOIN enrollments e ON c.id = e.course_id
                    WHERE e.student_id = ?";

$stmt_progress = $conn->prepare($progress_query);
$stmt_progress->bind_param("ii", $student_id, $student_id);
$stmt_progress->execute();
$progress_result = $stmt_progress->get_result();
?>

<!-- Topbar -->
<nav class="topbar">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
                <span class="text-lg font-bold text-white">Attendance<span class="text-gradient">Pro</span></span>
            </div>
            <div class="flex items-center gap-5">
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/5 border border-white/5">
                    <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                    <span class="text-sm font-semibold text-slate-300"><?php echo $_SESSION['full_name']; ?></span>
                </div>
                <a href="../logout.php" class="text-sm font-bold text-red-400 hover:text-red-300 transition-colors px-3 py-1.5 rounded-lg hover:bg-red-500/10">Logout</a>
            </div>
        </div>
    </div>
</nav>

<main class="relative z-10 max-w-6xl mx-auto px-6 py-12">
    <!-- Hero -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-12 animate-in">
        <div>
            <p class="text-sm font-bold text-indigo-400 uppercase tracking-widest mb-2">Student Dashboard</p>
            <h1 class="text-4xl font-black tracking-tight text-white">Welcome back!</h1>
            <p class="mt-2 text-lg text-slate-400 font-medium">Ready to mark your attendance for today's classes?</p>
        </div>
        <a href="scan_qr.php" class="btn-glow px-8 py-4 text-base">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
            Scan QR Code
        </a>
    </div>

    <!-- Progress Panel -->
    <div class="glass p-8 animate-in delay-1">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-xl font-bold text-white">Attendance Tracker</h2>
                <p class="text-sm text-slate-400 font-medium">Progress across enrolled courses</p>
            </div>
            <a href="my_attendance.php" class="text-sm font-bold text-indigo-400 hover:text-indigo-300 transition-colors flex items-center gap-1">
                View history
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">
            <?php while ($row = $progress_result->fetch_assoc()) { 
                $total = $row['total_sessions'];
                $attended = $row['attended_sessions'];
                $percentage = ($total > 0) ? round(($attended / $total) * 100) : 0;
                $is_low = ($percentage < 75 && $total > 0);
            ?>
                <div class="animate-in delay-2">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-bold text-white"><?php echo htmlspecialchars($row['course_name']); ?></h3>
                        <span class="text-sm font-black <?php echo $is_low ? 'text-red-400' : 'text-gradient'; ?>">
                            <?php echo $percentage; ?>%
                        </span>
                    </div>
                    
                    <div class="progress-track">
                        <div class="progress-fill <?php echo $is_low ? '' : ''; ?>" style="width: <?php echo $percentage; ?>;<?php echo $is_low ? 'background:linear-gradient(90deg,#ef4444,#f87171);' : ''; ?>"></div>
                    </div>

                    <div class="mt-3 flex justify-between items-center">
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest"><?php echo "$attended / $total sessions"; ?></p>
                        <?php if ($is_low) { ?>
                            <span class="badge-glow badge-warning text-[10px]">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                Low
                            </span>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
            <?php if ($progress_result->num_rows == 0) { ?>
                <div class="col-span-full py-16 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/5 text-slate-500 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <p class="text-slate-500 font-medium">You haven't been enrolled in any courses yet.</p>
                </div>
            <?php } ?>
        </div>
    </div>
</main>

<?php include("../includes/footer.php"); ?>
