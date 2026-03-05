// Game Tracker — main.js

// Toggle password visibility (suporta múltiplos campos)
function toggleVisibility(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (!input) return;
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    if (icon) icon.textContent = isPassword ? '🙈' : '👁';
}

// Character counter for NPSSO input
const npssoInput = document.getElementById('npsso');
const psnCount   = document.getElementById('psn-count');
if (npssoInput && psnCount) {
    npssoInput.addEventListener('input', () => {
        const len = npssoInput.value.length;
        psnCount.textContent = len;
        const counter = npssoInput.closest('.field-group')?.querySelector('.char-counter');
        if (counter) counter.classList.toggle('full', len === 64);
    });
}

// Animate progress bars on load (dashboard)
window.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.progress-fill').forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0';
        setTimeout(() => { bar.style.width = width; }, 100);
    });

    // Token countdown timer
    const timerEl   = document.getElementById('token-timer');
    const expiresAt = parseInt(document.body.dataset.expiresAt || '0', 10);

    if (timerEl && expiresAt) {
        function updateTimer() {
            const left = expiresAt - Math.floor(Date.now() / 1000);
            if (left <= 0) {
                timerEl.textContent = 'Renovando...';
                setTimeout(() => location.reload(), 1500);
                return;
            }
            if (left < 60) { timerEl.textContent = left + 's'; return; }
            const m = Math.floor(left / 60);
            const s = left % 60;
            if (m < 60) { timerEl.textContent = m + 'm ' + s + 's'; return; }
            const h = Math.floor(m / 60);
            timerEl.textContent = h + 'h ' + (m % 60) + 'm';
        }
        updateTimer();
        setInterval(updateTimer, 1000);
    }
});
