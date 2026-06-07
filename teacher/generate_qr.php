<?php
include("../includes/db.php");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../index.php");
    exit();
}
include("../includes/header.php");

$teacher_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT sessions.*, courses.course_name FROM sessions JOIN courses ON sessions.course_id = courses.id WHERE courses.teacher_id = '$teacher_id' ORDER BY sessions.id DESC");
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
        <p class="text-sm font-bold text-indigo-400 uppercase tracking-widest mb-2">Control Center</p>
        <h1 class="text-3xl font-black text-white tracking-tight">Broadcast Control</h1>
        <p class="text-slate-400 font-medium text-lg">Manage live attendance transmissions.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php while($row = mysqli_fetch_assoc($query)) { 
            $active = ($row['status'] == 'active');
        ?>
            <div id="session-card-<?php echo $row['id']; ?>" class="glass overflow-hidden transition-all duration-500 <?php echo $active ? 'ring-1 ring-indigo-500/50 shadow-[0_0_30px_rgba(99,102,241,0.15)]' : 'opacity-70'; ?>">
                <!-- Status bar -->
                <div class="h-1 w-full <?php echo $active ? 'bg-gradient-to-r from-indigo-500 via-purple-500 to-cyan-400' : 'bg-white/5'; ?> <?php echo $active ? 'animate-pulse-slow' : ''; ?>"></div>
                
                <div class="p-8">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest"><?php echo $row['session_date']; ?></span>
                            <h3 class="text-xl font-black text-white tracking-tight mt-1"><?php echo htmlspecialchars($row['course_name']); ?></h3>
                        </div>
                        <span id="badge-<?php echo $row['id']; ?>" class="badge-glow <?php echo $active ? 'badge-active' : 'badge-closed'; ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </div>
                    
                    <p class="text-sm font-medium text-slate-400 mb-8">"<?php echo htmlspecialchars($row['session_title']); ?>"</p>

                    <div class="space-y-4 pt-6" style="border-top:1px solid rgba(255,255,255,0.04);">
                        <div class="flex items-center justify-between text-xs font-bold text-slate-400 bg-white/5 p-3 rounded-xl border border-white/5">
                            <span class="flex items-center gap-2">
                                <svg class="h-4 w-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <?php echo substr($row['start_time'], 0, 5); ?> - <?php echo substr($row['end_time'], 0, 5); ?>
                            </span>
                            <span class="text-indigo-400">#<?php echo $row['id']; ?></span>
                        </div>

                        <div class="grid grid-cols-1 gap-3">
                            <a href="live_qr.php?id=<?php echo $row['id']; ?>" 
                               target="_blank" 
                               id="monitor-btn-<?php echo $row['id']; ?>"
                               class="btn-glow w-full py-4 text-xs font-bold uppercase tracking-widest <?php echo !$active ? 'hidden' : ''; ?>">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                Open Broadcaster
                            </a>

                            <button onclick="toggleSession(<?php echo $row['id']; ?>, '<?php echo $active ? 'stop' : 'start'; ?>')" 
                                    id="toggle-btn-<?php echo $row['id']; ?>"
                                    class="w-full py-4 text-xs font-bold uppercase tracking-widest rounded-xl transition-all flex items-center justify-center gap-2 border <?php echo $active ? 'border-red-500/30 text-red-400 bg-red-500/5 hover:bg-red-500/10' : 'border-indigo-500/30 text-indigo-400 bg-indigo-500/5 hover:bg-indigo-500/10'; ?>">
                                <?php if ($active) { ?>
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8 7a1 1 0 00-1 1v6a1 1 0 001 1h4a1 1 0 001-1V8a1 1 0 00-1-1H8z" clip-rule="evenodd"></path></svg>
                                    End Session
                                <?php } else { ?>
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg>
                                    Go Live
                                <?php } ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<script>
function toggleSession(id, action) {
    const btn = document.getElementById(`toggle-btn-${id}`);
    btn.disabled = true;
    btn.innerHTML = "Processing...";
    fetch('../api/toggle_session.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `session_id=${id}&action=${action}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') { location.reload(); }
    });
}
</script>
<?php include("../includes/footer.php"); ?>
