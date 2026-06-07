<?php
include("../includes/db.php");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../index.php");
    exit();
}
include("../includes/header.php");

$teacher_id = $_SESSION['user_id'];

$stats_query = "SELECT 
                    c.course_name, 
                    COUNT(DISTINCT e.student_id) as total_students,
                    (SELECT COUNT(DISTINCT a.student_id) 
                     FROM attendance a 
                     JOIN sessions s ON a.session_id = s.id 
                     WHERE s.course_id = c.id) as present_students
                FROM courses c
                LEFT JOIN enrollments e ON c.id = e.course_id
                WHERE c.teacher_id = ?
                GROUP BY c.id";

$stmt_stats = $conn->prepare($stats_query);
$stmt_stats->bind_param("i", $teacher_id);
$stmt_stats->execute();
$stats_result = $stmt_stats->get_result();

$course_names = [];
$attendance_rates = [];

while ($row = $stats_result->fetch_assoc()) {
    $course_names[] = $row['course_name'];
    $rate = ($row['total_students'] > 0) ? ($row['present_students'] / ($row['total_students'] * 1)) * 100 : 0; 
    $attendance_rates[] = round($rate, 2);
}
?>

<!-- Topbar -->
<nav class="topbar">
    <div class="max-w-[1600px] mx-auto px-6">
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

<div class="relative z-10 max-w-[1600px] mx-auto flex">
    <!-- Sidebar -->
    <aside class="sidebar w-64 shrink-0 p-5 hidden lg:block">
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4 px-3">Navigation</p>
        <nav class="space-y-1 mb-8">
            <a href="teacher_dashboard.php" class="sidebar-link active">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="manage_courses.php" class="sidebar-link">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                Courses
            </a>
            <a href="create_session.php" class="sidebar-link">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                New Session
            </a>
            <a href="session_list.php" class="sidebar-link">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                History
            </a>
            <a href="manual_attendance.php" class="sidebar-link">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Manual Entry
            </a>
        </nav>

        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4 px-3">Quick Actions</p>
        <div class="space-y-2">
            <a href="generate_qr.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold text-sm shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/40 transition-all hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                Live QR
            </a>
            <a href="attendance_report.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/5 text-slate-300 font-semibold text-sm border border-white/5 hover:bg-white/10 hover:text-white transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Analytics
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 px-6 lg:px-10 py-10">
        <div class="mb-10 animate-in">
            <p class="text-sm font-bold text-indigo-400 uppercase tracking-widest mb-2">Overview</p>
            <h1 class="text-4xl font-black tracking-tight text-white">Teacher Dashboard</h1>
            <p class="mt-2 text-lg text-slate-400">Course analytics and student activity.</p>
        </div>

        <!-- Chart -->
        <div class="glass p-8 animate-in delay-1">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-xl font-bold text-white">Attendance Analytics</h2>
                    <p class="text-slate-400 text-sm">Student turnout percentage by course</p>
                </div>
            </div>
            <div class="relative h-[450px]">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
Chart.defaults.font.family = "'Inter', sans-serif";
Chart.defaults.color = "#64748b";

const ctx = document.getElementById('attendanceChart').getContext('2d');
const gradient = ctx.createLinearGradient(0, 0, 0, 450);
gradient.addColorStop(0, 'rgba(99, 102, 241, 0.8)');
gradient.addColorStop(1, 'rgba(139, 92, 246, 0.3)');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($course_names); ?>,
        datasets: [{
            label: 'Attendance Rate',
            data: <?php echo json_encode($attendance_rates); ?>,
            backgroundColor: gradient,
            hoverBackgroundColor: '#818cf8',
            borderRadius: 12,
            barThickness: 45,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1e293b',
                borderColor: 'rgba(99,102,241,0.3)',
                borderWidth: 1,
                padding: 14,
                titleFont: { size: 14, weight: 'bold' },
                bodyFont: { size: 13 },
                displayColors: false,
                callbacks: { label: (ctx) => ` ${ctx.parsed.y}% Turnout` }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                grid: { color: 'rgba(255,255,255,0.04)', drawBorder: false },
                ticks: { padding: 10, callback: v => v + '%', color: '#475569' }
            },
            x: {
                grid: { display: false },
                ticks: { padding: 10, font: { weight: 'bold' }, color: '#94a3b8' }
            }
        }
    }
});
</script>

<?php include("../includes/footer.php"); ?>
