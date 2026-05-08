let draggedId = null;
let score = 0;
const total = 9;

const riddles = document.querySelectorAll(".riddle-card");
const dropZones = document.querySelectorAll(".drop-zone");

// Initialize drag and drop
riddles.forEach((card) => {
    card.addEventListener("dragstart", handleDragStart);
    card.addEventListener("dragend", handleDragEnd);
});

dropZones.forEach((zone) => {
    zone.addEventListener("dragover", handleDragOver);
    zone.addEventListener("dragleave", handleDragLeave);
    zone.addEventListener("drop", handleDrop);
});

function handleDragStart(e) {
    if (this.classList.contains("matched")) {
        e.preventDefault();
        return;
    }
    draggedId = this.dataset.id;
    this.classList.add("dragging");
    e.dataTransfer.effectAllowed = "move";
}

function handleDragEnd() {
    this.classList.remove("dragging");
}

function handleDragOver(e) {
    e.preventDefault();
    if (!this.classList.contains("correct")) this.classList.add("drag-over");
}

function handleDragLeave() {
    this.classList.remove("drag-over");
}

function handleDrop(e) {
    e.preventDefault();
    this.classList.remove("drag-over");

    if (this.classList.contains("correct")) return;

    const isCorrect = this.dataset.answer === draggedId;

    if (isCorrect) {
        handleCorrectMatch(this, draggedId);
    } else {
        handleIncorrectMatch(this);
    }

    draggedId = null;
}

function handleCorrectMatch(zone, riddleId) {
    zone.classList.add("correct", "pop-in");
    const riddleEl = document.getElementById("r-" + riddleId);
    riddleEl.classList.add("matched");

    const preview = zone.querySelector(".placed-riddle");
    const short = riddleEl.textContent.trim().substring(0, 60) + "…";
    preview.textContent = "↳ " + short;
    preview.style.display = "block";

    score++;
    updateScore();

    if (score === total) {
        setTimeout(() => document.getElementById("celebrate").classList.add("show"), 600);
    }
}

function handleIncorrectMatch(zone) {
    zone.classList.add("wrong");
    setTimeout(() => zone.classList.remove("wrong"), 500);
}

function updateScore() {
    document.getElementById("score-display").textContent = score + " / " + total;
    document.getElementById("progress-fill").style.width = (score / total) * 100 + "%";
}

function resetGame() {
    score = 0;
    updateScore();
    draggedId = null;

    riddles.forEach((c) => c.classList.remove("matched", "dragging"));
    dropZones.forEach((z) => {
        z.classList.remove("correct", "wrong", "drag-over", "pop-in");
        const preview = z.querySelector(".placed-riddle");
        if (preview) {
            preview.style.display = "none";
            preview.textContent = "";
        }
    });
}
