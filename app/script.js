// Timer functionality
let elapsedSeconds = 0;
let timerInterval;
let currentSessionId = null;

function formatTime(seconds) {
    const minutes = Math.floor(seconds / 60);
    const secs = seconds % 60;
    return `${String(minutes).padStart(2, "0")}:${String(secs).padStart(2, "0")}`;
}

function getTimerStorageKey() {
    return `elapsedSeconds_${currentSessionId}`;
}

function saveTimerToStorage() {
    localStorage.setItem(getTimerStorageKey(), elapsedSeconds);
}

function loadTimerFromStorage() {
    const saved = localStorage.getItem(getTimerStorageKey());
    return saved ? parseInt(saved) : 0;
}

function startTimer() {
    const timerDisplay = document.getElementById("timer");

    timerInterval = setInterval(() => {
        elapsedSeconds++;
        saveTimerToStorage();
        timerDisplay.textContent = formatTime(elapsedSeconds);
    }, 1000);
}

function stopTimer() {
    if (timerInterval) {
        clearInterval(timerInterval);
    }
}

function clearTimer() {
    localStorage.removeItem(getTimerStorageKey());
}

// Start timer when page loads
document.addEventListener("DOMContentLoaded", function () {
    // Get session ID from URL
    const urlParams = new URLSearchParams(window.location.search);
    currentSessionId = urlParams.get("session_id");

    if (!currentSessionId) {
        console.warn("No session_id found in URL");
        return;
    }

    // Load timer for this specific session
    elapsedSeconds = loadTimerFromStorage();

    // Update timer display
    const timerDisplay = document.getElementById("timer");
    if (timerDisplay) {
        timerDisplay.textContent = formatTime(elapsedSeconds);
    }

    startTimer();

    // Add elapsed time to form before submission
    const form = document.querySelector("form");
    if (form) {
        form.addEventListener("submit", function (e) {
            // Create hidden input for elapsed time
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = "elapsed_time";
            input.value = elapsedSeconds;
            form.appendChild(input);

            // Stop timer for this session
            stopTimer();
            // Timer will be cleared on result.php
        });
    }
});

// Als je naar een ander scherm gaat (winnen), clear de timer
window.addEventListener("beforeunload", function (e) {
    // Controleer of we naar result.php gaan (winnen)
    // Dit zal automatisch gebeuren via PHP redirect
});
