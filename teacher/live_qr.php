<?php
include("../includes/db.php");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../index.php");
    exit();
}
include("../includes/header.php");

$session_id = $_GET['id'];
$stmt = $conn->prepare("SELECT sessions.*, courses.course_name FROM sessions JOIN courses ON sessions.course_id = courses.id WHERE sessions.id = ?");
$stmt->bind_param("i", $session_id);
$stmt->execute();
$session = $stmt->get_result()->fetch_assoc();
?>

<div class="relative z-10 max-w-[1600px] mx-auto px-6 py-8 animate-in">
    <!-- Header Bar -->
    <div class="glass p-6 mb-10 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-6">
            <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow-lg shadow-indigo-500/20">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <h1 class="text-2xl font-black text-white tracking-tight"><?php echo htmlspecialchars($session['session_title']); ?></h1>
                <p class="text-sm font-bold text-indigo-400 uppercase tracking-widest mt-0.5"><?php echo htmlspecialchars($session['course_name']); ?></p>
            </div>
        </div>
        <div class="flex items-center gap-6">
            <div class="text-right hidden md:block">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Transmission</p>
                <p class="text-sm font-bold text-slate-300 font-mono"><?php echo $session['start_time']; ?> — <?php echo $session['end_time']; ?></p>
            </div>
            <a href="generate_qr.php" class="btn-ghost text-red-400 border-red-500/20 hover:bg-red-500/10 hover:text-red-300 px-6">End</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <!-- QR Column -->
        <div class="lg:col-span-8">
            <div class="glass p-12 flex flex-col items-center justify-center min-h-[700px]">
                <div class="relative group">
                    <div class="absolute -inset-6 rounded-[3rem] bg-gradient-to-r from-indigo-500/20 via-purple-500/20 to-cyan-400/20 blur-2xl opacity-60 group-hover:opacity-100 transition-all duration-1000"></div>
                    <div class="relative p-4 rounded-[2rem] bg-white">
                        <img id="qr-image" 
                             src="https://api.qrserver.com/v1/create-qr-code/?size=500x500&data=<?php echo $session['qr_token']; ?>" 
                             alt="QR Code"
                             class="w-[350px] h-[350px] sm:w-[450px] sm:h-[450px] rounded-2xl">
                    </div>
                </div>
                
                <div class="mt-16 flex flex-col items-center">
                    <div class="inline-flex items-center gap-3 bg-white/5 border border-white/10 px-8 py-3 rounded-2xl">
                        <svg class="h-5 w-5 animate-spin text-indigo-400" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span class="text-sm font-bold text-slate-300 uppercase tracking-widest">Refreshing in <span id="countdown" class="text-gradient font-mono tabular-nums">15</span>s</span>
                    </div>
                    <p class="mt-6 text-sm text-slate-500 font-medium">Display this QR code to your students.</p>
                </div>
            </div>
        </div>

        <!-- Live Metrics -->
        <div class="lg:col-span-4 space-y-8">
            <div class="glass p-8 overflow-hidden" style="background:linear-gradient(135deg,rgba(99,102,241,0.15),rgba(139,92,246,0.1));border-color:rgba(99,102,241,0.25);">
                <p class="text-[10px] font-bold uppercase tracking-widest text-indigo-300/70 mb-1">Live Count</p>
                <div class="flex items-baseline gap-2">
                    <span id="scan-count" class="text-6xl font-black text-white tracking-tighter">0</span>
                    <span class="text-lg font-bold text-indigo-300/60">students</span>
                </div>
            </div>

            <div class="glass overflow-hidden" style="padding:0;">
                <div class="p-6" style="border-bottom:1px solid rgba(255,255,255,0.05);">
                    <h3 class="text-xs font-bold text-slate-500 uppercase tracking-widest">Recent Activity</h3>
                </div>
                <div id="student-list" class="h-[450px] overflow-y-auto">
                    <div class="flex flex-col items-center justify-center h-full text-slate-600">
                        <svg class="h-12 w-12 mb-2 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        <p class="text-[10px] font-bold uppercase tracking-widest">Waiting for scans</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let timeLeft = 15;
    let sessionId = <?php echo $session_id; ?>;

    function refreshToken() {
        fetch('../api/refresh_token.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'session_id=' + sessionId
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('qr-image').src = "https://api.qrserver.com/v1/create-qr-code/?size=500x500&data=" + data.token;
                timeLeft = 15;
            }
        });
    }

    function updateLiveFeed() {
        fetch('../api/get_live_attendance.php?session_id=' + sessionId)
        .then(response => response.json())
        .then(data => {
            const list = document.getElementById('student-list');
            const counter = document.getElementById('scan-count');
            if (data.length > 0) {
                counter.innerText = data.length;
                list.innerHTML = '';
                data.forEach((student, index) => {
                    const div = document.createElement('div');
                    div.className = 'p-5 flex items-center justify-between hover:bg-white/5 transition-all animate-in';
                    div.style.borderBottom = '1px solid rgba(255,255,255,0.03)';
                    div.innerHTML = `
                        <div class="flex items-center gap-4">
                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500/20 to-purple-500/20 flex items-center justify-center text-indigo-300 font-bold text-xs border border-indigo-500/10">${student.full_name.charAt(0)}</div>
                            <div>
                                <p class="text-sm font-bold text-white">${student.full_name}</p>
                                <p class="text-[10px] font-bold text-slate-500 tabular-nums">${new Date(student.scan_time).toLocaleTimeString()}</p>
                            </div>
                        </div>
                        <span class="flex h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.5)]"></span>
                    `;
                    list.appendChild(div);
                });
            }
        });
    }

    setInterval(() => {
        timeLeft--;
        document.getElementById('countdown').innerText = timeLeft;
        if (timeLeft <= 0) refreshToken();
    }, 1000);

    setInterval(updateLiveFeed, 3000);
    updateLiveFeed();
</script>
<?php include("../includes/footer.php"); ?>
