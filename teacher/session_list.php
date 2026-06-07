<?php
include("../includes/db.php");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../index.php");
    exit();
}
include("../includes/header.php");

$teacher_id = $_SESSION['user_id'];
$current_time = date("Y-m-d H:i:s");
mysqli_query($conn, "UPDATE sessions SET status='closed' WHERE expires_at < '$current_time' AND status='active'");

$query = "SELECT s.id, c.course_name, s.session_title, s.session_date, s.start_time, s.end_time, s.status, s.expires_at FROM sessions s JOIN courses c ON s.course_id = c.id WHERE c.teacher_id = ? ORDER BY s.id DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $teacher_id);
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
            <a href="teacher_dashboard.php" class="btn-ghost text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Dashboard
            </a>
        </div>
    </div>
</nav>

<div class="relative z-10 max-w-7xl mx-auto px-6 py-12 animate-in">
    <div class="mb-10">
        <p class="text-sm font-bold text-indigo-400 uppercase tracking-widest mb-2">Archive</p>
        <h1 class="text-3xl font-black text-white tracking-tight">Session History</h1>
        <p class="text-slate-400 font-medium">Status of all attendance windows.</p>
    </div>

    <div class="glass overflow-hidden animate-in delay-1" style="padding:0;">
        <table id="sessionsTable" class="w-full text-left">
            <thead>
                <tr style="background:rgba(255,255,255,0.03);border-bottom:1px solid rgba(255,255,255,0.06);">
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-center">ID</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">Course</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">Session</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300 text-center">Timeline</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300 text-right">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { 
                    $active = ($row['status'] == 'active');
                ?>
                    <tr style="border-bottom:1px solid rgba(255,255,255,0.03);" class="hover:bg-indigo-500/5 transition-colors">
                        <td class="px-6 py-5 text-center">
                            <span class="text-xs font-bold text-slate-600 font-mono">#<?php echo $row['id']; ?></span>
                        </td>
                        <td class="px-6 py-5">
                            <span class="text-sm font-bold text-white"><?php echo htmlspecialchars($row['course_name']); ?></span>
                        </td>
                        <td class="px-6 py-5">
                            <span class="text-sm font-medium text-slate-400"><?php echo htmlspecialchars($row['session_title']); ?></span>
                        </td>
                        <td class="px-6 py-5 text-center">
                            <div class="inline-flex flex-col items-center">
                                <span class="text-xs font-bold text-slate-300 bg-white/5 px-2 py-0.5 rounded"><?php echo $row['session_date']; ?></span>
                                <span class="text-[10px] font-bold text-slate-500 mt-1"><?php echo $row['start_time']; ?> - <?php echo $row['end_time']; ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <span class="badge-glow <?php echo $active ? 'badge-active' : 'badge-closed'; ?>">
                                <span class="h-1.5 w-1.5 rounded-full <?php echo $active ? 'bg-emerald-400 animate-pulse' : 'bg-red-400'; ?>"></span>
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                    </tr>
                <?php } ?>
                <?php if ($result->num_rows == 0) { ?>
                    <tr><td colspan="5" class="px-6 py-32 text-center text-slate-600 font-medium">No sessions found.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#sessionsTable').DataTable({
            "pageLength": 10,
            "order": [[0, "desc"]],
            "language": { "search": "Filter sessions:" }
        });
    });
</script>
<?php include("../includes/footer.php"); ?>
