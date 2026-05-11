<?php
session_start();
include_once 'db/db.conn.php';

if (!isset($_SESSION['session_id'])) {
    header("Location: index.php");
    exit();
}

$sessionId = $_SESSION['session_id'];


$stmt = $pdo->prepare("SELECT s.started_at, s.team_id, t.team_name FROM sessions s JOIN teams t ON s.team_id = t.id WHERE s.id = :session_id");
$stmt->bindParam(':session_id', $sessionId);
$stmt->execute();

$session = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$session) {
    header("Location: index.php");
    exit();
}
?>
<!doctype html>
<html lang="nl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Escape Room — Raadsels & Antwoorden</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="../input.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;700;800&display=swap"
        rel="stylesheet" />
</head>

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
                <p class="text-muted-subtle">Sleep elk raadsel naar het juiste antwoord om te ontsnappen.</p>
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
            <div class="flex items-center gap-3 mb-5 ">
                <span class="theme-badge bg-[#2BE295] text-black">Code &amp; Hardware</span>
                <div class="flex-1 section-divider"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Riddles -->
                <div class="space-y-3" id="riddles-tech">
                    <p class="riddle-label">⠿ RAADSELS — SLEEP NAAR RECHTS</p>

                    <div class="riddle-card" draggable="true" data-id="keyboard" id="r-keyboard">
                        Ik heb sleutels maar geen sloten. Ik heb ruimte maar geen kamer. Je kunt wel Enter
                        indrukken, maar niet naar binnen gaan. Wat ben ik?
                    </div>
                    <div class="riddle-card" draggable="true" data-id="git" id="r-git">
                        Ik heb takken maar geen bladeren. Ik heb een stam maar geen schors. Ik help je samenvoegen,
                        maar ben geen snelweg. Wat ben ik?
                    </div>
                    <div class="riddle-card" draggable="true" data-id="bug" id="r-bug">
                        Ik verstop me in je logica. Ik heb geen stem, maar ik schreeuw naar je in rode tekst. Je
                        vindt me vaak pas als je test. Wat ben ik?
                    </div>
                    <div class="riddle-card" draggable="true" data-id="ram" id="r-ram">
                        Ik onthoud alles razendsnel terwijl je werkt, maar zodra de stroom uitvalt, ben ik alles
                        weer vergeten. Wat ben ik?
                    </div>
                </div>

                <!-- Drop zones -->
                <div class="space-y-3">
                    <p class="riddle-label">◎ ANTWOORDEN — SLEEP HIERHEEN</p>

                    <div class="drop-zone" data-answer="keyboard" id="dz-keyboard">
                        <div>
                            <div class="answer-label">Toetsenbord</div>
                            <div class="placed-riddle"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                    <div class="drop-zone" data-answer="ram" id="dz-ram">
                        <div>
                            <div class="answer-label">RAM (Werkgeheugen)</div>
                            <div class="placed-riddle"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                    <div class="drop-zone" data-answer="git" id="dz-git">
                        <div>
                            <div class="answer-label">Git / Repository</div>
                            <div class="placed-riddle"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                    <div class="drop-zone" data-answer="bug" id="dz-bug">
                        <div>
                            <div class="answer-label">Een Bug</div>
                            <div class="placed-riddle"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ─── THEME 2 ─── -->
        <section>
            <div class="flex items-center gap-3 mb-5 ">
                <span class="theme-badge bg-[#2BE295] text-black">Beroepen &amp; Nexed</span>
                <div class="flex-1 section-divider"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3" id="riddles-jobs">
                    <p class="riddle-label">⠿ RAADSELS — SLEEP NAAR RECHTS</p>

                    <div class="riddle-card" draggable="true" data-id="backend" id="r-backend">
                        Ik ben het onzichtbare fundament van het huis. Zonder mijn data heeft de mooie voorkant
                        niets om te laten zien. Welke rol ben ik?
                    </div>
                    <div class="riddle-card" draggable="true" data-id="devops" id="r-devops">
                        Ik bouw de brug tussen code schrijven en live gaan. Ik automatiseer de processen zodat
                        anderen zonder angst kunnen publiceren. Wie ben ik?
                    </div>
                    <div class="riddle-card" draggable="true" data-id="p2p" id="r-p2p">
                        Ik ben geen leraar, maar we zitten in hetzelfde schuitje. Als jij vastloopt, help ik jou, en
                        morgen help jij mij. Welk principe ben ik?
                    </div>
                </div>

                <div class="space-y-3">
                    <p class="riddle-label">◎ ANTWOORDEN — SLEEP HIERHEEN</p>

                    <div class="drop-zone" data-answer="backend" id="dz-backend">
                        <div>
                            <div class="answer-label">Backend Developer</div>
                            <div class="placed-riddle"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                    <div class="drop-zone" data-answer="p2p" id="dz-p2p">
                        <div>
                            <div class="answer-label">Peer-to-peer learning</div>
                            <div class="placed-riddle"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                    <div class="drop-zone" data-answer="devops" id="dz-devops">
                        <div>
                            <div class="answer-label">DevOps Engineer</div>
                            <div class="placed-riddle"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ─── THEME 3 ─── -->
        <section>
            <div class="flex items-center gap-3 mb-5">
                <span class="theme-badge bg-[#2BE295] text-black">Abstract &amp; Logica</span>
                <div class="flex-1 section-divider"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3" id="riddles-abstract">
                    <p class="riddle-label">⠿ RAADSELS — SLEEP NAAR RECHTS</p>

                    <div class="riddle-card" draggable="true" data-id="internet" id="r-internet">
                        Ik loop op nullen en enen, maar heb geen benen. Ik kan de hele wereld bereiken, maar blijf
                        altijd op een server staan. Wat ben ik?
                    </div>
                    <div class="riddle-card" draggable="true" data-id="lbd" id="r-lbd">
                        Je leert mij niet door te luisteren, en niet door urenlang uit een boek te lezen. Je snapt
                        me pas als je je handen vuilmaakt en het gewoon doet. Welk principe ben ik?
                    </div>
                </div>

                <div class="space-y-3">
                    <p class="riddle-label">◎ ANTWOORDEN — SLEEP HIERHEEN</p>

                    <div class="drop-zone" data-answer="lbd" id="dz-lbd">
                        <div>
                            <div class="answer-label">Learn by Doing</div>
                            <div class="placed-riddle"></div>
                        </div>
                        <span class="check-mark">✓</span>
                    </div>
                    <div class="drop-zone" data-answer="internet" id="dz-internet">
                        <div>
                            <div class="answer-label">Het Internet / Een Website</div>
                            <div class="placed-riddle"></div>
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
        <h1 class="text-3xl font-extrabold mt-6 glow-green">ONTSNAPPING GESLAAGD!</h1>
        <p class="celebrate-text">Alle raadsels correct gekoppeld. Je bent de beste escape room speler!</p>
        <button
            class="reset-btn"
            onclick="
                    resetGame();
                    document.getElementById('celebrate').classList.remove('show');
                ">
            ↺ Speel opnieuw
        </button>
    </div>

    <script src="riddle.js"></script>
</body>

</html>