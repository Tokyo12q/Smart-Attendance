<?php 
include("includes/db.php"); 
include("includes/header.php");
?>

<div class="relative z-10 flex items-center justify-center min-h-screen px-4">
    <div class="w-full max-w-[440px] animate-in">
        <!-- Logo -->
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-3xl bg-gradient-to-br from-indigo-500 via-purple-500 to-cyan-400 shadow-2xl shadow-indigo-500/30 mb-6 animate-glow">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
            <h1 class="text-4xl font-black tracking-tight text-gradient">Smart Attendance</h1>
            <p class="mt-3 text-slate-400 font-medium text-lg">Secure classroom portal</p>
        </div>

        <!-- Login Card -->
        <div class="glass-static p-8 rounded-2xl" style="background:rgba(17,24,39,0.6);backdrop-filter:blur(24px);border:1px solid rgba(99,102,241,0.15);box-shadow:0 24px 64px rgba(0,0,0,0.4),inset 0 1px 0 rgba(255,255,255,0.05);">
            <?php if (isset($_SESSION['error'])) { ?>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: '<?php echo addslashes($_SESSION['error']); unset($_SESSION['error']); ?>',
                            confirmButtonColor: '#6366f1'
                        });
                    });
                </script>
            <?php } ?>

            <form action="login.php" method="POST" class="space-y-6">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Sign in as</label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="role" value="teacher" class="peer sr-only" required>
                            <div class="p-3.5 text-center rounded-xl font-bold text-sm transition-all duration-300 border-2 border-white/5 text-slate-400 peer-checked:border-indigo-500 peer-checked:bg-indigo-500/15 peer-checked:text-indigo-300 peer-checked:shadow-[0_0_20px_rgba(99,102,241,0.2)] hover:border-white/10 hover:text-slate-300">
                                <svg class="w-5 h-5 mx-auto mb-1.5 opacity-60 peer-checked:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                Teacher
                            </div>
                        </label>
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="role" value="student" class="peer sr-only" required>
                            <div class="p-3.5 text-center rounded-xl font-bold text-sm transition-all duration-300 border-2 border-white/5 text-slate-400 peer-checked:border-indigo-500 peer-checked:bg-indigo-500/15 peer-checked:text-indigo-300 peer-checked:shadow-[0_0_20px_rgba(99,102,241,0.2)] hover:border-white/10 hover:text-slate-300">
                                <svg class="w-5 h-5 mx-auto mb-1.5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                Student
                            </div>
                        </label>
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="role" value="admin" class="peer sr-only" required>
                            <div class="p-3.5 text-center rounded-xl font-bold text-sm transition-all duration-300 border-2 border-white/5 text-slate-400 peer-checked:border-indigo-500 peer-checked:bg-indigo-500/15 peer-checked:text-indigo-300 peer-checked:shadow-[0_0_20px_rgba(99,102,241,0.2)] hover:border-white/10 hover:text-slate-300">
                                <svg class="w-5 h-5 mx-auto mb-1.5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Admin
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Email Address</label>
                    <input type="email" name="email" class="input-dark" placeholder="name@university.edu" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Password</label>
                    <input type="password" name="password" class="input-dark" placeholder="••••••••" required>
                </div>

                <button type="submit" name="login" class="btn-glow w-full py-4 text-base font-black tracking-wide mt-2">
                    Sign In
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                </button>
            </form>
        </div>

        <p class="mt-8 text-center text-sm font-medium text-slate-600">
            Securely encrypted portal &copy; <?php echo date('Y'); ?>
        </p>
    </div>
</div>

<?php include("includes/footer.php"); ?>