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
    <style>
        :root {
            --green: #00ff88;
            --green-dim: #00cc6a;
            --amber: #ffb800;
            --cyan: #00d4ff;
            --red: #ff4444;
            --surface: #0d1117;
            --surface2: #161b22;
            --surface3: #21262d;
            --border: #30363d;
            --text: #e6edf3;
            --text-muted: #8b949e;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Space Mono', monospace;
            background: var(--surface);
            color: var(--text);
            min-height: 100vh;
            background-image:
                radial-gradient(ellipse at 20% 50%, rgba(0, 255, 136, 0.04) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(0, 212, 255, 0.04) 0%, transparent 60%);
        }

        .scanline {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: repeating-linear-gradient(0deg,
                    transparent,
                    transparent 2px,
                    rgba(0, 0, 0, 0.03) 2px,
                    rgba(0, 0, 0, 0.03) 4px);
            pointer-events: none;
            z-index: 50;
        }

        h1 {
            font-family: 'Syne', sans-serif;
        }

        .glow-green {
            text-shadow: 0 0 20px rgba(0, 255, 136, 0.5);
        }

        .glow-cyan {
            text-shadow: 0 0 20px rgba(0, 212, 255, 0.5);
        }

        .theme-badge {
            font-size: 11px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 3px 10px;
            border-radius: 3px;
            border: 1px solid;
            font-family: 'Space Mono', monospace;
        }

        .riddle-card {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 14px 16px;
            cursor: grab;
            transition: all 0.18s ease;
            position: relative;
            user-select: none;
            font-size: 13px;
            line-height: 1.6;
            color: var(--text);
        }

        .riddle-card:hover {
            border-color: var(--green);
            background: var(--surface3);
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 255, 136, 0.15);
        }

        .riddle-card.dragging {
            opacity: 0.4;
            cursor: grabbing;
            transform: scale(0.97);
        }

        .riddle-card.matched {
            cursor: default;
            opacity: 0.5;
            border-style: dashed;
        }

        .riddle-card::before {
            content: '⠿';
            position: absolute;
            top: 12px;
            right: 12px;
            color: var(--text-muted);
            font-size: 14px;
        }

        .riddle-card.matched::before {
            display: none;
        }

        .drop-zone {
            background: var(--surface2);
            border: 1.5px dashed var(--border);
            border-radius: 8px;
            padding: 12px 14px;
            min-height: 64px;
            transition: all 0.18s ease;
            display: flex;
            align-items: center;
            position: relative;
        }

        .drop-zone.drag-over {
            border-color: var(--cyan);
            background: rgba(0, 212, 255, 0.06);
            box-shadow: 0 0 16px rgba(0, 212, 255, 0.2);
        }

        .drop-zone.correct {
            border-color: var(--green);
            border-style: solid;
            background: rgba(0, 255, 136, 0.06);
        }

        .drop-zone.wrong {
            border-color: var(--red);
            animation: shake 0.4s ease;
        }

        .drop-zone .answer-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .drop-zone.correct .answer-label {
            color: var(--green);
        }

        .drop-zone .placed-riddle {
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
            color: var(--green);
            font-size: 18px;
            display: none;
        }

        .drop-zone.correct .check-mark {
            display: block;
        }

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
                transform: scale(0.85);
                opacity: 0;
            }

            60% {
                transform: scale(1.04);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .pop-in {
            animation: popIn 0.35s ease forwards;
        }

        .progress-bar {
            height: 4px;
            background: var(--surface3);
            border-radius: 2px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--green), var(--cyan));
            border-radius: 2px;
            transition: width 0.4s ease;
        }

        .section-divider {
            border: none;
            border-top: 1px solid var(--border);
        }

        .terminal-tag {
            font-size: 11px;
            color: var(--green);
            letter-spacing: 0.08em;
        }

        .reset-btn {
            font-family: 'Space Mono', monospace;
            font-size: 12px;
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text-muted);
            padding: 7px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.15s;
            letter-spacing: 0.05em;
        }

        .reset-btn:hover {
            border-color: var(--red);
            color: var(--red);
        }

        .celebrate {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.85);
            z-index: 100;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .celebrate.show {
            display: flex;
        }

        .confetti-emoji {
            font-size: 64px;
            animation: popIn 0.5s ease;
        }
    </style>
</head>

<body>

    <div class="scanline"></div>

    <!-- HEADER -->
    <div class="max-w-5xl mx-auto px-6 pt-10 pb-6">
        <div class="flex items-start justify-between flex-wrap gap-4">
            <div>
                <p class="terminal-tag mb-2">// ESCAPE ROOM CHALLENGE</p>
                <h1 class="text-4xl font-extrabold tracking-tight glow-green" style="color: var(--green);">
                    Raadsel<span style="color: var(--cyan);">Match</span>
                </h1>
                <p style="color: var(--text-muted); font-size: 13px; margin-top: 8px;">
                    Sleep elk raadsel naar het juiste antwoord om te ontsnappen.
                </p>
            </div>
            <div class="flex flex-col items-end gap-3">
                <div class="flex items-center gap-3">
                    <span style="color: var(--text-muted); font-size: 12px;">VOORTGANG</span>
                    <span id="score-display" style="color: var(--green); font-size: 18px; font-weight: 700;">0 / 9</span>
                </div>
                <div class="progress-bar w-48">
                    <div class="progress-fill" id="progress-fill" style="width: 0%"></div>
                </div>
                <button class="reset-btn" onclick="resetGame()">↺ Reset</button>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-6 pb-16 space-y-10">

        <!-- ─── THEME 1 ─── -->
        <section>
            <div class="flex items-center gap-3 mb-5">
                <span class="theme-badge" style="color: var(--green); border-color: var(--green); background: rgba(0,255,136,0.06);">
                    💻 Code &amp; Hardware
                </span>
                <div class="flex-1 section-divider"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Riddles -->
                <div class="space-y-3" id="riddles-tech">
                    <p style="font-size: 11px; color: var(--text-muted); letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 10px;">⠿ RAADSELS — SLEEP NAAR RECHTS</p>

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
                    <p style="font-size: 11px; color: var(--text-muted); letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 10px;">◎ ANTWOORDEN — SLEEP HIERHEEN</p>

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
                <span class="theme-badge" style="color: var(--cyan); border-color: var(--cyan); background: rgba(0,212,255,0.06);">
                    🧑‍💼 Beroepen &amp; Nexed
                </span>
                <div class="flex-1 section-divider"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3" id="riddles-jobs">
                    <p style="font-size: 11px; color: var(--text-muted); letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 10px;">⠿ RAADSELS — SLEEP NAAR RECHTS</p>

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
                    <p style="font-size: 11px; color: var(--text-muted); letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 10px;">◎ ANTWOORDEN — SLEEP HIERHEEN</p>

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
                <span class="theme-badge" style="color: var(--amber); border-color: var(--amber); background: rgba(255,184,0,0.06);">
                    🧠 Abstract &amp; Logica
                </span>
                <div class="flex-1 section-divider"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3" id="riddles-abstract">
                    <p style="font-size: 11px; color: var(--text-muted); letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 10px;">⠿ RAADSELS — SLEEP NAAR RECHTS</p>

                    <div class="riddle-card" draggable="true" data-id="internet" id="r-internet">
                        Ik loop op nullen en enen, maar heb geen benen. Ik kan de hele wereld bereiken, maar blijf altijd op een server staan. Wat ben ik?
                    </div>
                    <div class="riddle-card" draggable="true" data-id="lbd" id="r-lbd">
                        Je leert mij niet door te luisteren, en niet door urenlang uit een boek te lezen. Je snapt me pas als je je handen vuilmaakt en het gewoon doet. Welk principe ben ik?
                    </div>
                </div>

                <div class="space-y-3">
                    <p style="font-size: 11px; color: var(--text-muted); letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 10px;">◎ ANTWOORDEN — SLEEP HIERHEEN</p>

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
        <h1 class="text-3xl font-extrabold mt-6 glow-green" style="color: var(--green); font-family: 'Syne', sans-serif;">
            ONTSNAPPING GESLAAGD!
        </h1>
        <p style="color: var(--text-muted); font-family: 'Space Mono', monospace; margin-top: 12px; font-size: 13px; text-align: center; max-width: 360px;">
            Alle raadsels correct gekoppeld. Je bent de beste escape room speler!
        </p>
        <button class="reset-btn mt-8" style="font-size: 14px; padding: 10px 28px;" onclick="resetGame(); document.getElementById('celebrate').classList.remove('show')">
            ↺ Speel opnieuw
        </button>
    </div>

    <script>
        let draggedId = null;
        let score = 0;
        const total = 9;

        const riddles = document.querySelectorAll('.riddle-card');
        const dropZones = document.querySelectorAll('.drop-zone');

        riddles.forEach(card => {
            card.addEventListener('dragstart', e => {
                if (card.classList.contains('matched')) {
                    e.preventDefault();
                    return;
                }
                draggedId = card.dataset.id;
                card.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
            });
            card.addEventListener('dragend', () => {
                card.classList.remove('dragging');
            });
        });

        dropZones.forEach(zone => {
            zone.addEventListener('dragover', e => {
                e.preventDefault();
                if (!zone.classList.contains('correct')) zone.classList.add('drag-over');
            });
            zone.addEventListener('dragleave', () => {
                zone.classList.remove('drag-over');
            });
            zone.addEventListener('drop', e => {
                e.preventDefault();
                zone.classList.remove('drag-over');
                if (zone.classList.contains('correct')) return;

                const correct = zone.dataset.answer === draggedId;

                if (correct) {
                    zone.classList.add('correct', 'pop-in');
                    const riddleEl = document.getElementById('r-' + draggedId);
                    riddleEl.classList.add('matched');

                    const preview = zone.querySelector('.placed-riddle');
                    const short = riddleEl.textContent.trim().substring(0, 60) + '…';
                    preview.textContent = '↳ ' + short;
                    preview.style.display = 'block';

                    score++;
                    updateScore();
                    if (score === total) setTimeout(() => document.getElementById('celebrate').classList.add('show'), 600);
                } else {
                    zone.classList.add('wrong');
                    setTimeout(() => zone.classList.remove('wrong'), 500);
                }

                draggedId = null;
            });
        });

        function updateScore() {
            document.getElementById('score-display').textContent = score + ' / ' + total;
            document.getElementById('progress-fill').style.width = (score / total * 100) + '%';
        }

        function resetGame() {
            score = 0;
            updateScore();
            draggedId = null;

            riddles.forEach(c => c.classList.remove('matched', 'dragging'));
            dropZones.forEach(z => {
                z.classList.remove('correct', 'wrong', 'drag-over', 'pop-in');
                const preview = z.querySelector('.placed-riddle');
                if (preview) {
                    preview.style.display = 'none';
                    preview.textContent = '';
                }
            });
        }
    </script>
</body>

</html>