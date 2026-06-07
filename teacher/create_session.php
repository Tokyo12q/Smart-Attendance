<?php
include("../includes/db.php");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../index.php");
    exit();
}
include("../includes/header.php");

$teacher_id = $_SESSION['user_id'];
$message = "";

$stmt_courses = $conn->prepare("SELECT * FROM courses WHERE teacher_id = ? ORDER BY id DESC");
$stmt_courses->bind_param("i", $teacher_id);
$stmt_courses->execute();
$course_query = $stmt_courses->get_result();

if (isset($_POST['create_session'])) {
    $course_id = $_POST['course_id'];
    $session_title = $_POST['session_title'];
    $session_date = $_POST['session_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $qr_token = md5(uniqid(rand(), true));
    $expires_at = date("Y-m-d H:i:s", strtotime("+1 minute"));

    $stmt_insert = $conn->prepare("INSERT INTO sessions (course_id, session_title, qr_token, session_date, start_time, end_time, expires_at, status, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?, ?, 'active', ?, ?)");
    $stmt_insert->bind_param("issssssdd", $course_id, $session_title, $qr_token, $session_date, $start_time, $end_time, $expires_at, $latitude, $longitude);

    if ($stmt_insert->execute()) $message = "Success: Session launched successfully.";
}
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

<div class="relative z-10 max-w-2xl mx-auto px-6 py-16 animate-in">
    <div class="text-center mb-12">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 shadow-lg shadow-indigo-500/20 mb-4">
            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <h1 class="text-4xl font-black text-white tracking-tight">Launch Session</h1>
        <p class="mt-3 text-slate-400 font-medium">Create a dynamic attendance window with geofencing.</p>
    </div>

    <?php if ($message) { ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({ icon: 'success', title: 'Launched!', text: '<?php echo addslashes($message); ?>', confirmButtonColor: '#6366f1' }).then(() => { window.location.href = "teacher_dashboard.php"; });
            });
        </script>
    <?php } ?>

    <div class="glass p-10">
        <form method="POST" class="space-y-8">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Course</label>
                <select name="course_id" class="input-dark" required>
                    <option value="">Select a Course</option>
                    <?php while($course = $course_query->fetch_assoc()) { ?>
                        <option value="<?php echo $course['id']; ?>"><?php echo htmlspecialchars($course['course_name']); ?></option>
                    <?php } ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Session Title</label>
                <input type="text" name="session_title" class="input-dark" placeholder="e.g. Morning Theory Workshop" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Date</label>
                    <input type="date" name="session_date" class="input-dark text-xs" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Start</label>
                    <input type="time" name="start_time" class="input-dark text-xs" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">End</label>
                    <input type="time" name="end_time" class="input-dark text-xs" required>
                </div>
            </div>

            <div class="pt-6" style="border-top:1px solid rgba(255,255,255,0.06);">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-9 h-9 rounded-lg bg-indigo-500/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <h3 class="text-sm font-bold text-white">Geofence</h3>
                    </div>
                    <button type="button" onclick="getLocation()" class="text-xs font-bold text-indigo-400 hover:text-indigo-300 bg-indigo-500/10 px-3 py-2 rounded-lg transition-all hover:bg-indigo-500/20">Capture GPS</button>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <input type="text" id="lat" name="latitude" class="input-dark font-mono text-xs" placeholder="Latitude" readonly required>
                    <input type="text" id="lon" name="longitude" class="input-dark font-mono text-xs" placeholder="Longitude" readonly required>
                </div>
                <p class="mt-3 text-[10px] text-slate-600 font-bold uppercase tracking-widest">Students must be within 100m of these coordinates.</p>
            </div>

            <div class="flex gap-4">
                <a href="teacher_dashboard.php" class="btn-ghost flex-shrink-0 px-6 py-4 text-xs font-bold uppercase tracking-widest">Cancel</a>
                <button type="submit" name="create_session" class="btn-glow flex-1 py-4 text-xs font-bold uppercase tracking-widest">Start Session</button>
            </div>
        </form>
    </div>
</div>

<script>
function getLocation() {
    const btn = event.currentTarget;
    btn.innerHTML = "Querying GPS...";
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            document.getElementById('lat').value = position.coords.latitude;
            document.getElementById('lon').value = position.coords.longitude;
            btn.innerHTML = "✓ GPS Locked";
            btn.className = "text-xs font-bold text-emerald-400 bg-emerald-500/10 px-3 py-2 rounded-lg";
        });
    }
}
</script>
<?php include("../includes/footer.php"); ?>
