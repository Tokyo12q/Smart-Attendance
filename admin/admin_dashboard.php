<?php
include("../includes/db.php");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
include("../includes/header.php");

$t_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM teachers"))['total'];
$s_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students"))['total'];
$c_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM courses"))['total'];
$sess_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM sessions"))['total'];
?>

<nav class="topbar">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center shadow-lg border border-white/10">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <span class="text-lg font-bold text-white">System<span class="text-gradient">Admin</span></span>
            </div>
            <a href="../logout.php" class="text-sm font-bold text-red-400 hover:text-red-300 transition-colors px-3 py-1.5 rounded-lg hover:bg-red-500/10">Logout</a>
        </div>
    </div>
</nav>

<main class="relative z-10 max-w-7xl mx-auto px-6 py-12">
    <div class="mb-12 animate-in">
        <p class="text-sm font-bold text-indigo-400 uppercase tracking-widest mb-2">Control Panel</p>
        <h1 class="text-4xl font-black text-white tracking-tight">Admin Dashboard</h1>
        <p class="mt-2 text-lg text-slate-400 font-medium">System overview and management.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
        <div class="stat-card animate-in delay-1">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Teachers</p>
            <p class="text-4xl font-black text-gradient" data-count="<?php echo $t_count; ?>"><?php echo $t_count; ?></p>
        </div>
        <div class="stat-card animate-in delay-2">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Students</p>
            <p class="text-4xl font-black text-gradient" data-count="<?php echo $s_count; ?>"><?php echo $s_count; ?></p>
        </div>
        <div class="stat-card animate-in delay-3">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Courses</p>
            <p class="text-4xl font-black text-white" data-count="<?php echo $c_count; ?>"><?php echo $c_count; ?></p>
        </div>
        <div class="stat-card animate-in delay-4">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Sessions</p>
            <p class="text-4xl font-black text-white" data-count="<?php echo $sess_count; ?>"><?php echo $sess_count; ?></p>
        </div>
    </div>

    <!-- Management Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="glass p-8 animate-in delay-3">
            <div class="flex items-center gap-4 mb-8">
                <div class="h-12 w-12 rounded-2xl bg-indigo-500/10 border border-indigo-500/15 flex items-center justify-center text-indigo-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div>
                    <h2 class="text-2xl font-black text-white tracking-tight">Faculty</h2>
                    <p class="text-sm font-medium text-slate-500">Manage teacher accounts.</p>
                </div>
            </div>
            <a href="admin_users.php?role=teacher" class="btn-glow w-full py-4 text-xs font-bold uppercase tracking-widest">Manage Teachers</a>
        </div>

        <div class="glass p-8 animate-in delay-4">
            <div class="flex items-center gap-4 mb-8">
                <div class="h-12 w-12 rounded-2xl bg-emerald-500/10 border border-emerald-500/15 flex items-center justify-center text-emerald-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div>
                    <h2 class="text-2xl font-black text-white tracking-tight">Students</h2>
                    <p class="text-sm font-medium text-slate-500">Manage student accounts.</p>
                </div>
            </div>
            <a href="admin_users.php?role=student" class="btn-glow w-full py-4 text-xs font-bold uppercase tracking-widest" style="background:linear-gradient(135deg,#10b981,#06b6d4);box-shadow:0 4px 20px rgba(16,185,129,0.3);">Manage Students</a>
        </div>
    </div>
</main>

<?php include("../includes/footer.php"); ?>
