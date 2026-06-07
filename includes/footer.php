<script>
// Stagger animate elements
document.querySelectorAll('.animate-in').forEach((el, i) => {
    el.style.animationDelay = `${i * 0.08}s`;
});
// Counter animation for stat numbers
document.querySelectorAll('[data-count]').forEach(el => {
    const target = parseInt(el.dataset.count);
    let current = 0;
    const step = Math.max(1, Math.floor(target / 40));
    const timer = setInterval(() => {
        current += step;
        if (current >= target) { current = target; clearInterval(timer); }
        el.textContent = current;
    }, 30);
});
</script>
</body>
</html>