// Timer functionality
let elapsedSeconds = 0;
let timerInterval;

function formatTime(seconds) {
    const minutes = Math.floor(seconds / 60);
    const secs = seconds % 60;
    return `${String(minutes).padStart(2, "0")}:${String(secs).padStart(2, "0")}`;
}

function startTimer() {
    const timerDisplay = document.getElementById("timer");

    timerInterval = setInterval(() => {
        elapsedSeconds++;
        timerDisplay.textContent = formatTime(elapsedSeconds);
    }, 1000);
}

// Start timer when page loads
document.addEventListener("DOMContentLoaded", function () {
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
        });
    }
});
