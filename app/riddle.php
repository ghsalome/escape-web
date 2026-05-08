<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape Room — Raadsels & Antwoorden</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;700;800&display=swap" rel="stylesheet">
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;700;800&display=swap');
    @import url('https://cdn.jsdelivr.net/npm/tailwindcss@3/base.css');

    *,
    *::before,
    *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    :root {
        --font-mono: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        --color-emerald-400: oklch(76.5% 0.177 163.223);
        --color-emerald-500: oklch(69.6% 0.17 162.48);
        --color-cyan-200: oklch(91.7% 0.08 205.041);
        --color-slate-800: oklch(27.9% 0.041 260.031);
        --color-slate-900: oklch(20.8% 0.042 265.755);
        --color-slate-950: oklch(12.9% 0.042 264.695);
        --color-black: #000;
        --color-white: #fff;

        /* Semantic aliases */
        --bg: var(--color-slate-950);
        --bg-2: var(--color-slate-900);
        --bg-3: var(--color-slate-800);
        --accent-green: var(--color-emerald-400);
        --accent-green-dim: var(--color-emerald-500);
        --accent-cyan: var(--color-cyan-200);
        --text: var(--color-white);
        --text-muted: oklch(60% 0.03 260);
        --border: oklch(32% 0.04 260);
    }

    /* ─── BASE ─── */

    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'Space Mono', var(--font-mono);
        background-color: var(--bg);
        color: var(--text);
        min-height: 100vh;
        background-image:
            radial-gradient(ellipse at 15% 50%, oklch(76.5% 0.177 163.223 / 0.05) 0%, transparent 55%),
            radial-gradient(ellipse at 85% 15%, oklch(91.7% 0.08 205.041 / 0.05) 0%, transparent 55%);
    }

    h1 {
        font-family: 'Syne', sans-serif;
    }

    /* ─── SCANLINE overlay ─── */

    .scanline {
        position: fixed;
        inset: 0;
        background: repeating-linear-gradient(0deg,
                transparent,
                transparent 2px,
                oklch(0% 0 0 / 0.025) 2px,
                oklch(0% 0 0 / 0.025) 4px);
        pointer-events: none;
        z-index: 50;
    }

    /* ─── TYPOGRAPHY helpers ─── */

    .glow-green {
        color: var(--accent-green);
        text-shadow: 0 0 24px oklch(76.5% 0.177 163.223 / 0.45);
    }

    .glow-cyan {
        color: var(--accent-cyan);
        text-shadow: 0 0 24px oklch(91.7% 0.08 205.041 / 0.55);
    }

    .terminal-tag {
        font-size: 11px;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--accent-green);
        font-family: var(--font-mono);
    }

    .text-muted-subtle {
        color: var(--text-muted);
        font-size: 13px;
        margin-top: 8px;
    }

    .text-muted-label {
        color: var(--text-muted);
        font-size: 12px;
        letter-spacing: 0.06em;
    }

    .text-score {
        color: var(--accent-green);
        font-size: 18px;
        font-weight: 700;
    }

    .riddle-label {
        font-size: 11px;
        color: var(--text-muted);
        letter-spacing: 0.1em;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    /* ─── LAYOUT ─── */

    .max-w-5xl {
        max-width: 64rem;
    }

    .mx-auto {
        margin-left: auto;
        margin-right: auto;
    }

    .px-6 {
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }

    .pt-10 {
        padding-top: 2.5rem;
    }

    .pb-6 {
        padding-bottom: 1.5rem;
    }

    .pb-16 {
        padding-bottom: 4rem;
    }

    .mb-2 {
        margin-bottom: 0.5rem;
    }

    .mb-5 {
        margin-bottom: 1.25rem;
    }

    .mt-6 {
        margin-top: 1.5rem;
    }

    .mt-8 {
        margin-top: 2rem;
    }

    .flex {
        display: flex;
    }

    .flex-col {
        flex-direction: column;
    }

    .flex-1 {
        flex: 1;
    }

    .flex-wrap {
        flex-wrap: wrap;
    }

    .items-start {
        align-items: flex-start;
    }

    .items-center {
        align-items: center;
    }

    .items-end {
        align-items: flex-end;
    }

    .justify-between {
        justify-content: space-between;
    }

    .justify-center {
        justify-content: center;
    }

    .gap-3 {
        gap: 0.75rem;
    }

    .gap-4 {
        gap: 1rem;
    }

    .gap-6 {
        gap: 1.5rem;
    }

    .w-48 {
        width: 12rem;
    }

    .grid {
        display: grid;
    }

    .grid-cols-1 {
        grid-template-columns: repeat(1, 1fr);
    }

    @media (min-width: 768px) {
        .md\:grid-cols-2 {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .space-y-3>*+* {
        margin-top: 0.75rem;
    }

    .space-y-10>*+* {
        margin-top: 2.5rem;
    }

    .text-3xl {
        font-size: 1.875rem;
        line-height: 2.25rem;
    }

    .text-4xl {
        font-size: 2.25rem;
        line-height: 2.5rem;
    }

    .font-extrabold {
        font-weight: 800;
    }

    .tracking-tight {
        letter-spacing: -0.025em;
    }

    .text-center {
        text-align: center;
    }

    /* ─── SECTION DIVIDER ─── */

    .section-divider {
        border: none;
        border-top: 1px solid var(--border);
        align-self: center;
    }

    /* ─── THEME BADGES ─── */

    .theme-badge {
        font-size: 11px;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        padding: 4px 12px;
        border-radius: 4px;
        border: 1px solid;
        font-family: var(--font-mono);
        white-space: nowrap;
    }

    .theme-badge-green {
        color: var(--accent-green);
        border-color: oklch(76.5% 0.177 163.223 / 0.5);
        background: oklch(76.5% 0.177 163.223 / 0.07);
    }

    .theme-badge-cyan {
        color: var(--accent-cyan);
        border-color: oklch(91.7% 0.08 205.041 / 0.5);
        background: oklch(91.7% 0.08 205.041 / 0.07);
    }

    .theme-badge-amber {
        color: oklch(83% 0.16 84);
        border-color: oklch(83% 0.16 84 / 0.5);
        background: oklch(83% 0.16 84 / 0.07);
    }

    /* ─── RIDDLE CARDS ─── */

    .riddle-card {
        background: var(--bg-2);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 14px 40px 14px 16px;
        cursor: grab;
        transition: border-color 0.18s ease, background 0.18s ease,
            transform 0.18s ease, box-shadow 0.18s ease, opacity 0.18s ease;
        position: relative;
        user-select: none;
        font-size: 13px;
        line-height: 1.65;
        color: var(--text);
    }

    .riddle-card::before {
        content: '⠿';
        position: absolute;
        top: 12px;
        right: 12px;
        color: var(--text-muted);
        font-size: 14px;
    }

    .riddle-card:hover {
        border-color: var(--accent-green);
        background: var(--bg-3);
        transform: translateY(-2px);
        box-shadow: 0 4px 24px oklch(76.5% 0.177 163.223 / 0.14);
    }

    .riddle-card.dragging {
        opacity: 0.35;
        cursor: grabbing;
        transform: scale(0.97);
    }

    .riddle-card.matched {
        cursor: default;
        opacity: 0.4;
        border-style: dashed;
    }

    .riddle-card.matched::before {
        display: none;
    }

    /* ─── DROP ZONES ─── */

    .drop-zone {
        background: var(--bg-2);
        border: 1.5px dashed var(--border);
        border-radius: 8px;
        padding: 12px 42px 12px 14px;
        min-height: 64px;
        display: flex;
        align-items: center;
        position: relative;
        transition: border-color 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
    }

    .drop-zone.drag-over {
        border-color: var(--accent-cyan);
        background: oklch(91.7% 0.08 205.041 / 0.06);
        box-shadow: 0 0 18px oklch(91.7% 0.08 205.041 / 0.18);
    }

    .drop-zone.correct {
        border-color: var(--accent-green);
        border-style: solid;
        background: oklch(76.5% 0.177 163.223 / 0.06);
    }

    .drop-zone.wrong {
        border-color: oklch(65% 0.22 25);
        animation: shake 0.4s ease;
    }

    /* ─── DROP ZONE CONTENT ─── */

    .answer-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--text-muted);
        letter-spacing: 0.07em;
        text-transform: uppercase;
    }

    .drop-zone.correct .answer-label {
        color: var(--accent-green);
    }

    .placed-riddle {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 4px;
        line-height: 1.5;
        font-style: italic;
    }

    .check-mark {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--accent-green);
        font-size: 18px;
        font-weight: 700;
        display: none;
    }

    .drop-zone.correct .check-mark {
        display: block;
    }

    /* ─── PROGRESS BAR ─── */

    .progress-bar {
        height: 4px;
        background: var(--bg-3);
        border-radius: 2px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        width: 0%;
        background: linear-gradient(90deg, var(--accent-green), var(--accent-cyan));
        border-radius: 2px;
        transition: width 0.4s ease;
    }

    /* ─── RESET BUTTON ─── */

    .reset-btn {
        font-family: var(--font-mono);
        font-size: 12px;
        background: transparent;
        border: 1px solid var(--border);
        color: var(--text-muted);
        padding: 7px 16px;
        border-radius: 6px;
        cursor: pointer;
        letter-spacing: 0.05em;
        transition: border-color 0.15s, color 0.15s;
    }

    .reset-btn:hover {
        border-color: oklch(65% 0.22 25);
        color: oklch(65% 0.22 25);
    }

    /* ─── CELEBRATE OVERLAY ─── */

    .celebrate {
        display: none;
        position: fixed;
        inset: 0;
        background: oklch(0% 0 0 / 0.88);
        z-index: 100;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        text-align: center;
        padding: 2rem;
    }

    .celebrate.show {
        display: flex;
    }

    .confetti-emoji {
        font-size: 64px;
        animation: popIn 0.5s ease;
    }

    .celebrate-text {
        color: var(--text-muted);
        font-family: var(--font-mono);
        margin-top: 12px;
        font-size: 13px;
        max-width: 360px;
        line-height: 1.7;
    }

    .celebrate .reset-btn {
        margin-top: 2rem;
        font-size: 14px;
        padding: 10px 28px;
    }

    /* ─── ANIMATIONS ─── */

    @keyframes shake {

        0%,
        100% {
            transform: translateX(0);
        }

        20% {
            transform: translateX(-6px);
        }

        40% {
            transform: translateX(6px);
        }

        60% {
            transform: translateX(-4px);
        }

        80% {
            transform: translateX(4px);
        }
    }

    @keyframes popIn {
        0% {
            transform: scale(0.82);
            opacity: 0;
        }

        60% {
            transform: scale(1.05);
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .pop-in {
        animation: popIn 0.35s ease forwards;
    }
</style>

<body>

    <div class="scanline"></div>

    <!-- HEADER -->
    <div class="max-w-5xl mx-auto px-6 pt-10 pb-6">
        <div class="flex items-start justify-between flex-wrap gap-4">
            <div>
                <p class="terminal-tag mb-2">// ESCAPE ROOM CHALLENGE</p>
                <h1 class="text-4xl font-extrabold tracking-tight glow-green">
                    Raadsel<span class="glow-cyan">Match</span>
                </h1>
                <p class="text-muted-subtle">
                    Sleep elk raadsel naar het juiste antwoord om te ontsnappen.
                </p>
            </div>
            <div class="flex flex-col items-end gap-3">
                <div class="flex items-center gap-3">
                    <span class="text-muted-label">VOORTGANG</span>
                    <span id="score-display" class="text-score">0 / 9</span>
                </div>
                <div class="progress-bar w-48">
                    <div class="progress-fill" id="progress-fill"></div>
                </div>
                <button class="reset-btn" onclick="resetGame()">↺ Reset</button>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-6 pb-16 space-y-10">

        <!-- ─── THEME 1 ─── -->
        <section>
            <div class="flex items-center gap-3 mb-5">
                <span class="theme-badge theme-badge-green">
                    💻 Code &amp; Hardware
                </span>
                <div class="flex-1 section-divider"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Riddles -->
                <div class="space-y-3" id="riddles-tech">
                    <p class="riddle-label">⠿ RAADSELS — SLEEP NAAR RECHTS</p>

                    <div class="riddle-card" draggable="true" data-id="keyboard" id="r-keyboard">
                        Ik heb sleutels maar geen sloten. Ik heb ruimte maar geen kamer. Je kunt wel Enter indrukken, maar niet naar binnen gaan. Wat ben ik?
                    </div>
                    <div class="riddle-card" draggable="true" data-id="git" id="r-git">
                        Ik heb takken maar geen bladeren. Ik heb een stam maar geen schors. Ik help je samenvoegen, maar ben geen snelweg. Wat ben ik?
                    </div>
                    <div class="riddle-card" draggable="true" data-id="bug" id="r-bug">
                        Ik verstop me in je logica. Ik heb geen stem, maar ik schreeuw naar je in rode tekst. Je vindt me vaak pas als je test. Wat ben ik?
                    </div>
                    <div class="riddle-card" draggable="true" data-id="ram" id="r-ram">
                        Ik onthoud alles razendsnel terwijl je werkt, maar zodra de stroom uitvalt, ben ik alles weer vergeten. Wat ben ik?
                    </div>
                </div>

                <!-- Drop zones -->
                <div class="space-y-3">
                    <p class="riddle-label">◎ ANTWOORDEN — SLEEP HIERHEEN</p>

                    <div class="drop-zone" data-answer="keyboard" id="dz-keyboard">
                        <div>
                            <div class="answer-label">Toetsenbord</div>
                            <div class="placed-riddle" style="display:none"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                    <div class="drop-zone" data-answer="ram" id="dz-ram">
                        <div>
                            <div class="answer-label">RAM (Werkgeheugen)</div>
                            <div class="placed-riddle" style="display:none"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                    <div class="drop-zone" data-answer="git" id="dz-git">
                        <div>
                            <div class="answer-label">Git / Repository</div>
                            <div class="placed-riddle" style="display:none"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                    <div class="drop-zone" data-answer="bug" id="dz-bug">
                        <div>
                            <div class="answer-label">Een Bug</div>
                            <div class="placed-riddle" style="display:none"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ─── THEME 2 ─── -->
        <section>
            <div class="flex items-center gap-3 mb-5">
                <span class="theme-badge theme-badge-cyan">
                    🧑‍💼 Beroepen &amp; Nexed
                </span>
                <div class="flex-1 section-divider"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3" id="riddles-jobs">
                    <p class="riddle-label">⠿ RAADSELS — SLEEP NAAR RECHTS</p>

                    <div class="riddle-card" draggable="true" data-id="backend" id="r-backend">
                        Ik ben het onzichtbare fundament van het huis. Zonder mijn data heeft de mooie voorkant niets om te laten zien. Welke rol ben ik?
                    </div>
                    <div class="riddle-card" draggable="true" data-id="devops" id="r-devops">
                        Ik bouw de brug tussen code schrijven en live gaan. Ik automatiseer de processen zodat anderen zonder angst kunnen publiceren. Wie ben ik?
                    </div>
                    <div class="riddle-card" draggable="true" data-id="p2p" id="r-p2p">
                        Ik ben geen leraar, maar we zitten in hetzelfde schuitje. Als jij vastloopt, help ik jou, en morgen help jij mij. Welk principe ben ik?
                    </div>
                </div>

                <div class="space-y-3">
                    <p class="riddle-label">◎ ANTWOORDEN — SLEEP HIERHEEN</p>

                    <div class="drop-zone" data-answer="backend" id="dz-backend">
                        <div>
                            <div class="answer-label">Backend Developer</div>
                            <div class="placed-riddle" style="display:none"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                    <div class="drop-zone" data-answer="p2p" id="dz-p2p">
                        <div>
                            <div class="answer-label">Peer-to-peer learning</div>
                            <div class="placed-riddle" style="display:none"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                    <div class="drop-zone" data-answer="devops" id="dz-devops">
                        <div>
                            <div class="answer-label">DevOps Engineer</div>
                            <div class="placed-riddle" style="display:none"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ─── THEME 3 ─── -->
        <section>
            <div class="flex items-center gap-3 mb-5">
                <span class="theme-badge theme-badge-amber">
                    🧠 Abstract &amp; Logica
                </span>
                <div class="flex-1 section-divider"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3" id="riddles-abstract">
                    <p class="riddle-label">⠿ RAADSELS — SLEEP NAAR RECHTS</p>

                    <div class="riddle-card" draggable="true" data-id="internet" id="r-internet">
                        Ik loop op nullen en enen, maar heb geen benen. Ik kan de hele wereld bereiken, maar blijf altijd op een server staan. Wat ben ik?
                    </div>
                    <div class="riddle-card" draggable="true" data-id="lbd" id="r-lbd">
                        Je leert mij niet door te luisteren, en niet door urenlang uit een boek te lezen. Je snapt me pas als je je handen vuilmaakt en het gewoon doet. Welk principe ben ik?
                    </div>
                </div>

                <div class="space-y-3">
                    <p class="riddle-label">◎ ANTWOORDEN — SLEEP HIERHEEN</p>

                    <div class="drop-zone" data-answer="lbd" id="dz-lbd">
                        <div>
                            <div class="answer-label">Learn by Doing</div>
                            <div class="placed-riddle" style="display:none"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                    <div class="drop-zone" data-answer="internet" id="dz-internet">
                        <div>
                            <div class="answer-label">Het Internet / Een Website</div>
                            <div class="placed-riddle" style="display:none"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <!-- CELEBRATE OVERLAY -->
    <div class="celebrate" id="celebrate">
        <div class="confetti-emoji">🎉</div>
        <h1 class="text-3xl font-extrabold mt-6 glow-green">
            ONTSNAPPING GESLAAGD!
        </h1>
        <p class="celebrate-text">
            Alle raadsels correct gekoppeld. Je bent de beste escape room speler!
        </p>
        <button class="reset-btn" onclick="resetGame(); document.getElementById('celebrate').classList.remove('show')">
            ↺ Speel opnieuw
        </button>
    </div>

    <script src="riddle.js"></script>
</body>

</html>