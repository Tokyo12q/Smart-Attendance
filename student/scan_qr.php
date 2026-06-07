<?php
include("../includes/db.php");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php");
    exit();
}
include("../includes/header.php");
?>

<div class="relative z-10 max-w-2xl mx-auto px-4 py-20 animate-in">
    <div class="text-center mb-12">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-cyan-400 shadow-lg shadow-indigo-500/20 mb-4">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
        </div>
        <h1 class="text-4xl font-black text-white tracking-tight">Scan QR Code</h1>
        <p class="mt-3 text-lg text-slate-400 font-medium">Verify your attendance via secure QR scan.</p>
    </div>

    <div class="glass overflow-hidden" style="border:1px solid rgba(99,102,241,0.2);box-shadow:0 32px 64px rgba(0,0,0,0.4),0 0 0 1px rgba(99,102,241,0.1);">
        <div id="reader" class="w-full" style="background:#0a0e1a;"></div>
        
        <div class="p-10">
            <div id="result-container" class="flex flex-col items-center text-center space-y-6">
                <div id="status-icon" class="h-20 w-20 rounded-[2rem] bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 transition-all duration-500">
                    <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <div class="space-y-2">
                    <h3 id="result-title" class="text-xl font-black text-white tracking-tight">Awaiting Scan</h3>
                    <p id="result-text" class="text-sm font-medium text-slate-400">Point your camera at the QR code displayed by your teacher.</p>
                </div>
                <div id="loading-bar" class="hidden w-48 h-1 bg-white/5 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-indigo-500 to-cyan-400 animate-[loading_1.5s_infinite]"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-12 flex justify-center">
        <a href="student_dashboard.php" class="btn-ghost px-8 py-3 text-xs font-bold uppercase tracking-widest">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Dashboard
        </a>
    </div>
</div>

<style>
@keyframes loading {
    0% { width: 0; transform: translateX(-100%); }
    50% { width: 100%; transform: translateX(0); }
    100% { width: 0; transform: translateX(100%); }
}
#reader video { border-radius: 0 !important; }
#reader__scan_region { padding: 0 !important; }
#reader { color: var(--text-secondary) !important; }
#reader a { color: var(--accent-light) !important; }
</style>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
function onScanSuccess(decodedText, decodedResult) {
    const title = document.getElementById("result-title");
    const text = document.getElementById("result-text");
    const icon = document.getElementById("status-icon");
    const loading = document.getElementById("loading-bar");

    title.innerText = "Synchronizing...";
    text.innerText = "Verifying GPS coordinates and security tokens.";
    loading.classList.remove("hidden");
    icon.className = "h-20 w-20 rounded-[2rem] bg-white/5 flex items-center justify-center text-slate-500 scale-90 opacity-50 transition-all duration-500";

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            fetch("../api/process_attendance.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "qr_token=" + encodeURIComponent(decodedText) + "&latitude=" + position.coords.latitude + "&longitude=" + position.coords.longitude
            })
            .then(response => response.text())
            .then(data => {
                loading.classList.add("hidden");
                text.innerText = data;
                if (data.includes("successfully")) {
                    title.innerText = "Access Granted";
                    icon.innerHTML = '<svg class="h-10 w-10 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
                    icon.className = "h-20 w-20 rounded-[2rem] bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center shadow-lg shadow-emerald-500/10 scale-100 opacity-100 transition-all duration-500";
                } else {
                    title.innerText = "Verification Failed";
                    icon.innerHTML = '<svg class="h-10 w-10 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
                    icon.className = "h-20 w-20 rounded-[2rem] bg-red-500/10 border border-red-500/20 flex items-center justify-center shadow-lg shadow-red-500/10 scale-100 opacity-100 transition-all duration-500";
                }
            });
        }, function(error) {
            loading.classList.add("hidden");
            title.innerText = "GPS Offline";
            text.innerText = "Precise location data is required for validation.";
        });
    }
    html5QrcodeScanner.clear();
}
let html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 20, qrbox: 280 });
html5QrcodeScanner.render(onScanSuccess);
</script>
<?php include("../includes/footer.php"); ?>
