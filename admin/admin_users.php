<?php
include("../includes/db.php");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
include("../includes/header.php");

$role = $_GET['role'] ?? 'teacher';
$table = ($role === 'teacher') ? 'teachers' : 'students';
$title = ($role === 'teacher') ? 'Faculty Management' : 'Student Registry';

// Handle Add User
if (isset($_POST['add_user'])) {
    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $pass_raw = $_POST['password'];
    $student_code = null;
    if ($table === 'students') {
        if (!empty($_POST['student_code'])) {
            $student_code = trim($_POST['student_code']);
        } else {
            $result = $conn->query("SELECT student_code FROM students WHERE student_code LIKE 'ST%' ORDER BY CAST(SUBSTRING(student_code, 3) AS UNSIGNED) DESC LIMIT 1");
            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $last_num = (int) substr($row['student_code'], 2);
                $student_code = 'ST' . str_pad($last_num + 1, 3, '0', STR_PAD_LEFT);
            } else {
                $student_code = 'ST001';
            }
        }
    }

    // Check for duplicate email
    $check = $conn->prepare("SELECT id FROM $table WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error_message = "A user with this email already exists.";
    } elseif (strlen($pass_raw) < 4) {
        $error_message = "Password must be at least 4 characters.";
    } else {
        $pass = password_hash($pass_raw, PASSWORD_DEFAULT);
        try {
            if ($table === 'students') {
                $stmt = $conn->prepare("INSERT INTO students (student_code, full_name, email, password) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $student_code, $name, $email, $pass);
            } else {
                $stmt = $conn->prepare("INSERT INTO teachers (full_name, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $name, $email, $pass);
            }
            if ($stmt->execute()) {
                $message = ucfirst($role) . " added successfully.";
            } else {
                $error_message = "Database error: " . $stmt->error;
            }
        } catch (mysqli_sql_exception $e) {
            if (strpos($e->getMessage(), 'student_code') !== false) {
                $error_message = "Error: A student with this Student Code already exists.";
            } else {
                $error_message = "Database error: " . $e->getMessage();
            }
        }
    }
}

// Handle Updates
if (isset($_POST['update_user'])) {
    $uid = $_POST['user_id'];
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $student_code = $_POST['student_code'] ?? null;
    
    try {
        if (!empty($_POST['new_password'])) {
            $pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            if ($table === 'students') {
                $stmt = $conn->prepare("UPDATE students SET student_code = ?, full_name = ?, email = ?, password = ? WHERE id = ?");
                $stmt->bind_param("ssssi", $student_code, $name, $email, $pass, $uid);
            } else {
                $stmt = $conn->prepare("UPDATE teachers SET full_name = ?, email = ?, password = ? WHERE id = ?");
                $stmt->bind_param("sssi", $name, $email, $pass, $uid);
            }
        } else {
            if ($table === 'students') {
                $stmt = $conn->prepare("UPDATE students SET student_code = ?, full_name = ?, email = ? WHERE id = ?");
                $stmt->bind_param("sssi", $student_code, $name, $email, $uid);
            } else {
                $stmt = $conn->prepare("UPDATE teachers SET full_name = ?, email = ? WHERE id = ?");
                $stmt->bind_param("ssi", $name, $email, $uid);
            }
        }
        $stmt->execute();
        $message = "User updated successfully.";
    } catch (mysqli_sql_exception $e) {
        if (strpos($e->getMessage(), 'student_code') !== false) {
            $error_message = "Error: A student with this Student Code already exists.";
        } else {
            $error_message = "Database error: " . $e->getMessage();
        }
    }
}

// Handle Deletion
if (isset($_POST['delete_user'])) {
    $uid = $_POST['user_id'];
    $stmt = $conn->prepare("DELETE FROM $table WHERE id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $message = "User removed from system.";
}

$users = mysqli_query($conn, "SELECT * FROM $table ORDER BY full_name ASC");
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
            <a href="admin_dashboard.php" class="btn-ghost text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Dashboard
            </a>
        </div>
    </div>
</nav>

<div class="relative z-10 max-w-7xl mx-auto px-6 py-12 animate-in">
    <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-bold text-indigo-400 uppercase tracking-widest mb-2"><?php echo ucfirst($role); ?>s</p>
            <h1 class="text-3xl font-black text-white tracking-tight"><?php echo $title; ?></h1>
            <p class="text-slate-400 font-medium">Manage user accounts and credentials.</p>
        </div>
        <button onclick="openAddModal()" id="addUserBtn" class="btn-glow flex items-center gap-2 px-5 py-3 text-sm font-bold">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Add <?php echo ucfirst($role); ?>
        </button>
    </div>

    <?php if (isset($message)) { ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Done!',
                    text: '<?php echo addslashes($message); ?>',
                    confirmButtonColor: '#6366f1'
                });
            });
        </script>
    <?php } ?>

    <?php if (isset($error_message)) { ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: '<?php echo addslashes($error_message); ?>',
                    confirmButtonColor: '#6366f1'
                });
            });
        </script>
    <?php } ?>

    <div class="glass overflow-hidden animate-in delay-1" style="padding:0;">
        <table id="usersTable" class="w-full text-left">
            <thead>
                <tr style="background:rgba(255,255,255,0.03);border-bottom:1px solid rgba(255,255,255,0.06);">
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">ID</th>
                    <?php if ($role === 'student'): ?>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">Code</th>
                    <?php endif; ?>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">Name</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300">Email</th>
                    <th class="px-6 py-4 text-sm font-bold text-slate-300 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($users)) { ?>
                    <tr style="border-bottom:1px solid rgba(255,255,255,0.03);" class="hover:bg-indigo-500/5 transition-all">
                        <td class="px-6 py-5 font-mono text-xs text-slate-600">#<?php echo $row['id']; ?></td>
                        <?php if ($role === 'student'): ?>
                        <td class="px-6 py-5 font-mono text-sm text-slate-300"><?php echo htmlspecialchars($row['student_code']); ?></td>
                        <?php endif; ?>
                        <td class="px-6 py-5 font-bold text-white"><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td class="px-6 py-5 font-medium text-slate-400"><?php echo htmlspecialchars($row['email']); ?></td>
                        <td class="px-6 py-5 text-right flex justify-end gap-2">
                            <button onclick="openModal('<?php echo $row['id']; ?>', '<?php echo addslashes($row['full_name']); ?>', '<?php echo $row['email']; ?>'<?php if($role==='student') echo ", '" . addslashes($row['student_code']) . "'"; ?>)" class="p-2 text-indigo-400 hover:bg-indigo-500/10 rounded-lg transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>
                            <form method="POST" onsubmit="return confirm('Delete this user permanently?');">
                                <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="delete_user" class="p-2 text-red-400 hover:bg-red-500/10 rounded-lg transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add User Modal -->
<div id="addModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" style="background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);">
    <div class="glass w-full max-w-md p-8 animate-in" style="background:rgba(17,24,39,0.95);border:1px solid rgba(99,102,241,0.25);box-shadow:0 32px 64px rgba(0,0,0,0.5),0 0 80px rgba(99,102,241,0.08);">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
            </div>
            <div>
                <h2 class="text-xl font-black text-white">Add New <?php echo ucfirst($role); ?></h2>
                <p class="text-xs text-slate-500 font-medium">Create a new user account</p>
            </div>
        </div>
        <form method="POST" id="addUserForm" class="space-y-4">
            <?php if ($role === 'student'): ?>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Student Code</label>
                <input type="text" name="student_code" class="input-dark" placeholder="Leave blank for auto-generation">
            </div>
            <?php endif; ?>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Full Name</label>
                <input type="text" name="full_name" class="input-dark" placeholder="Enter full name" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Email Address</label>
                <input type="email" name="email" class="input-dark" placeholder="name@university.edu" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Password</label>
                <div style="position:relative;">
                    <input type="password" name="password" id="addPassword" class="input-dark" placeholder="Min. 4 characters" required minlength="4" style="padding-right:44px;">
                    <button type="button" onclick="togglePassword()" id="togglePassBtn" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;padding:4px;color:#64748b;" title="Show password">
                        <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </button>
                </div>
            </div>
            <div style="padding:12px;border-radius:12px;background:rgba(99,102,241,0.06);border:1px solid rgba(99,102,241,0.1);margin-top:8px;">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-xs text-slate-400">The user will use these credentials to log in to the system.</p>
                </div>
            </div>
            <div class="flex gap-3 pt-4">
                <button type="button" onclick="closeAddModal()" class="btn-ghost flex-1">Cancel</button>
                <button type="submit" name="add_user" class="btn-glow flex-1 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Add <?php echo ucfirst($role); ?>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" style="background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);">
    <div class="glass w-full max-w-md p-8 animate-in" style="background:rgba(17,24,39,0.9);border:1px solid rgba(99,102,241,0.2);">
        <h2 class="text-2xl font-black text-white mb-6">Edit User</h2>
        <form method="POST" class="space-y-4">
            <input type="hidden" id="modal_uid" name="user_id">
            <?php if ($role === 'student'): ?>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Student Code</label>
                <input type="text" id="modal_student_code" name="student_code" class="input-dark" required>
            </div>
            <?php endif; ?>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Full Name</label>
                <input type="text" id="modal_name" name="full_name" class="input-dark" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Email</label>
                <input type="email" id="modal_email" name="email" class="input-dark" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">New Password (optional)</label>
                <input type="text" name="new_password" class="input-dark font-mono text-xs" placeholder="Leave blank to keep">
            </div>
            <div class="flex gap-3 pt-4">
                <button type="button" onclick="closeModal()" class="btn-ghost flex-1">Cancel</button>
                <button type="submit" name="update_user" class="btn-glow flex-1">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
// Edit Modal
function openModal(id, name, email, studentCode = '') {
    document.getElementById('modal_uid').value = id;
    document.getElementById('modal_name').value = name;
    document.getElementById('modal_email').value = email;
    const scInput = document.getElementById('modal_student_code');
    if (scInput) {
        scInput.value = studentCode;
    }
    document.getElementById('editModal').classList.remove('hidden');
}
function closeModal() {
    document.getElementById('editModal').classList.add('hidden');
}

// Add Modal
function openAddModal() {
    document.getElementById('addModal').classList.remove('hidden');
    document.getElementById('addUserForm').reset();
}
function closeAddModal() {
    document.getElementById('addModal').classList.add('hidden');
}

// Toggle password visibility
function togglePassword() {
    const input = document.getElementById('addPassword');
    const btn = document.getElementById('togglePassBtn');
    if (input.type === 'password') {
        input.type = 'text';
        btn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>';
    } else {
        input.type = 'password';
        btn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>';
    }
}

// Close modals on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
        closeAddModal();
    }
});

// Close modals on backdrop click
document.getElementById('addModal').addEventListener('click', function(e) {
    if (e.target === this) closeAddModal();
});
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>
<script>
    $(document).ready(function() {
        $('#usersTable').DataTable({
            "pageLength": 10,
            "language": { "search": "Filter users:" }
        });
    });
</script>

<?php include("../includes/footer.php"); ?>
