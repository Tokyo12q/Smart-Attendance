<?php
include("../includes/db.php");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../index.php");
    exit();
}
include("../includes/header.php");

$teacher_id = $_SESSION['user_id'];
$message = "";

if (isset($_POST['add_course'])) {
    $course_name = $_POST['course_name'];
    $course_code = $_POST['course_code'];
    if (!empty($course_name) && !empty($course_code)) {
        $stmt_check = $conn->prepare("SELECT * FROM courses WHERE course_code = ?");
        $stmt_check->bind_param("s", $course_code);
        $stmt_check->execute();
        if ($stmt_check->get_result()->num_rows > 0) {
            $message = "Error: Course code already exists.";
        } else {
            $stmt_insert = $conn->prepare("INSERT INTO courses (course_name, course_code, teacher_id) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("ssi", $course_name, $course_code, $teacher_id);
            if ($stmt_insert->execute()) $message = "Success: Course added successfully.";
        }
    }
}

$stmt_list = $conn->prepare("SELECT * FROM courses WHERE teacher_id = ? ORDER BY id DESC");
$stmt_list->bind_param("i", $teacher_id);
$stmt_list->execute();
$courses = $stmt_list->get_result();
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

<div class="relative z-10 max-w-6xl mx-auto px-6 py-12 animate-in">
    <div class="mb-10">
        <p class="text-sm font-bold text-indigo-400 uppercase tracking-widest mb-2">Management</p>
        <h1 class="text-3xl font-black text-white tracking-tight">Course Catalog</h1>
        <p class="text-slate-400 font-medium">Manage your teaching curriculum and subjects.</p>
    </div>

    <?php if ($message) { ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: '<?php echo strpos($message, "Error") !== false ? "error" : "success"; ?>',
                    title: '<?php echo strpos($message, "Error") !== false ? "Error" : "Success"; ?>',
                    text: '<?php echo addslashes($message); ?>',
                    confirmButtonColor: '#6366f1'
                });
            });
        </script>
    <?php } ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <div class="lg:col-span-1">
            <div class="glass p-6 sticky top-24">
                <h2 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    New Course
                </h2>
                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Title</label>
                        <input type="text" name="course_name" class="input-dark" placeholder="e.g. Advanced Calculus" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Code</label>
                        <input type="text" name="course_code" class="input-dark" placeholder="e.g. MATH-402" required>
                    </div>
                    <button type="submit" name="add_course" class="btn-glow w-full">Create Course</button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="glass overflow-hidden" style="padding:0;">
                <table id="coursesTable" class="w-full text-left">
                    <thead>
                        <tr style="background:rgba(255,255,255,0.03);border-bottom:1px solid rgba(255,255,255,0.06);">
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">Status</th>
                            <th class="px-6 py-4 text-sm font-bold text-slate-300">Subject</th>
                            <th class="px-6 py-4 text-sm font-bold text-slate-300">Code</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $courses->fetch_assoc()) { ?>
                            <tr style="border-bottom:1px solid rgba(255,255,255,0.03);" class="hover:bg-indigo-500/5 transition-colors">
                                <td class="px-6 py-5">
                                    <span class="flex h-2.5 w-2.5 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.5)]"></span>
                                </td>
                                <td class="px-6 py-5 font-bold text-white"><?php echo htmlspecialchars($row['course_name']); ?></td>
                                <td class="px-6 py-5">
                                    <span class="bg-white/5 text-slate-300 px-2.5 py-1 rounded-lg text-xs font-bold border border-white/5"><?php echo htmlspecialchars($row['course_code']); ?></span>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if ($courses->num_rows == 0) { ?>
                            <tr><td colspan="3" class="px-6 py-20 text-center text-slate-600 font-medium">No courses yet.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#coursesTable').DataTable({
            "pageLength": 10,
            "language": { "search": "Search courses:" }
        });
    });
</script>
<?php include("../includes/footer.php"); ?>
