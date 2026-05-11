const TOTAL = 10;
let score = 0;
let draggedWord = null;
let draggedChipId = null;

// ── Drag from word bank ──
document.querySelectorAll(".word-chip").forEach((chip) => {
    chip.addEventListener("dragstart", (e) => {
        if (chip.classList.contains("used")) {
            e.preventDefault();
            return;
        }
        draggedWord = chip.dataset.word;
        draggedChipId = chip.id;
        chip.classList.add("dragging");
        e.dataTransfer.effectAllowed = "move";
    });
    chip.addEventListener("dragend", () => chip.classList.remove("dragging"));
});

// ── Drop zone handlers ──
function dragOver(e, slot) {
    e.preventDefault();
    if (!slot.classList.contains("correct")) slot.classList.add("drag-over");
}

function dragLeave(slot) {
    slot.classList.remove("drag-over");
}

function drop(e, slot) {
    e.preventDefault();
    slot.classList.remove("drag-over");
    if (slot.classList.contains("correct")) return;

    const correct = slot.dataset.answer.toLowerCase() === draggedWord.toLowerCase();

    if (correct) {
        slot.classList.remove("empty");
        slot.classList.add("correct", "pop-in");
        slot.textContent = draggedWord;

        const chip = document.getElementById(draggedChipId);
        chip.classList.add("used");

        score++;
        updateScore();

        // Check if whole sentence card is done
        const card = slot.closest(".sentence-card");
        if (card) {
            const blanks = card.querySelectorAll(".blank-slot");
            const allDone = [...blanks].every((b) => b.classList.contains("correct"));
            if (allDone) card.classList.add("all-correct");
        }

        if (score === TOTAL) {
            setTimeout(() => document.getElementById("celebrate").classList.add("show"), 600);
        }
    } else {
        slot.classList.add("wrong");
        setTimeout(() => slot.classList.remove("wrong"), 500);
    }

    draggedWord = null;
    draggedChipId = null;
}

function updateScore() {
    document.getElementById("score-display").textContent = score + " / " + TOTAL;
    document.getElementById("progress-fill").style.width = (score / TOTAL) * 100 + "%";
}

function resetGame() {
    score = 0;
    updateScore();
    draggedWord = null;
    draggedChipId = null;

    document.querySelectorAll(".blank-slot").forEach((slot) => {
        slot.classList.remove("correct", "wrong", "drag-over", "pop-in");
        slot.classList.add("empty");
        slot.textContent = "";
    });
    document.querySelectorAll(".sentence-card").forEach((c) => c.classList.remove("all-correct"));
    document.querySelectorAll(".word-chip").forEach((c) => c.classList.remove("used", "dragging"));
}
