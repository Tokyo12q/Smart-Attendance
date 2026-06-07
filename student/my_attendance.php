<?php
include("../includes/db.php");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php");
    exit();
}
include("../includes/header.php");

$student_id = $_SESSION['user_id'];
$query = "SELECT c.course_name, s.session_title, s.session_date, a.scan_time, 'Present' AS status FROM attendance a JOIN sessions s ON a.session_id = s.id JOIN courses c ON s.course_id = c.id WHERE a.student_id = ? ORDER BY a.scan_time DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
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
            <a href="student_dashboard.php" class="btn-ghost text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Dashboard
            </a>
        </div>
    </div>
</nav>

<div class="relative z-10 max-w-5xl mx-auto px-6 py-12 animate-in">
    <div class="mb-10">
        <p class="text-sm font-bold text-indigo-400 uppercase tracking-widest mb-2">Activity Log</p>
        <h1 class="text-3xl font-black text-white tracking-tight">Your Attendance</h1>
        <p class="text-slate-400 font-medium">Detailed log of your recorded sessions.</p>
    </div>

    <div class="glass overflow-hidden animate-in delay-1" style="padding:0;">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr style="background:rgba(255,255,255,0.03);border-bottom:1px solid rgba(255,255,255,0.06);">
                    <th class="px-8 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Subject</th>
                    <th class="px-8 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Session</th>
                    <th class="px-8 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-center">Timestamp</th>
                    <th class="px-8 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-right">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr style="border-bottom:1px solid rgba(255,255,255,0.03);" class="hover:bg-indigo-500/5 transition-all">
                        <td class="px-8 py-5">
                            <span class="text-sm font-bold text-white"><?php echo htmlspecialchars($row['course_name']); ?></span>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-sm font-medium text-slate-400"><?php echo htmlspecialchars($row['session_title']); ?></span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <div class="inline-flex flex-col">
                                <span class="text-xs font-bold text-slate-300 bg-white/5 px-2 py-0.5 rounded-md"><?php echo $row['session_date']; ?></span>
                                <span class="text-[10px] font-bold text-slate-500 mt-1"><?php echo date('H:i:s', strtotime($row['scan_time'])); ?></span>
                            </div>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <span class="badge-glow badge-success">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                Recorded
                            </span>
                        </td>
                    </tr>
                <?php } ?>
                <?php if ($result->num_rows == 0) { ?>
                    <tr><td colspan="4" class="px-8 py-32 text-center text-slate-600 font-medium text-lg">No attendance records found.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php include("../includes/footer.php"); ?>
