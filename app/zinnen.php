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
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;700;800&display=swap"
        rel="stylesheet" />
    <!-- <link rel="stylesheet" href="style.css"> -->
    <link rel="stylesheet" href="input.css">
    <title>Escape Room — Vul de Zin Aan</title>
</head>

<body class="bg-[#0f1117] text-slate-100 min-h-screen">
    <div class="scanline"></div>

    <!-- HEADER -->
    <div class="max-w-4xl mx-auto px-6 pt-10 pb-6">
        <div class="flex items-start justify-between flex-wrap gap-4">
            <div>
                <p class="text-[11px] tracking-[0.12em] uppercase text-[#2BE295] mb-2">// ESCAPE ROOM CHALLENGE</p>
                <h1 class="text-4xl font-extrabold tracking-tight text-[#2BE295]">
                    Vul de <span class="text-[#16754D]">Zin</span> Aan
                </h1>
                <p class="text-[#64748b] text-[13px] mt-1.5">
                    Sleep het juiste woord naar de lege plek in de zin.
                </p>
            </div>
            <div class="flex flex-col items-end gap-3">
                <div class="flex items-center gap-3">
                    <span class="text-[#64748b] text-[12px] tracking-wider">VOORTGANG</span>
                    <span id="score-display" class="text-[#2BE295] text-lg font-bold">0 / 10</span>
                </div>
                <div class="w-48 h-1 bg-[#1f2535] rounded-full overflow-hidden">
                    <div class="progress-fill" id="progress-fill"></div>
                </div>
                <button
                    class="font-mono text-[12px] bg-transparent border border-[#2a2f3d] text-[#64748b] px-4 py-1.5 rounded-md tracking-wider cursor-pointer transition-colors hover:border-red-500 hover:text-red-500"
                    onclick="resetGame()">↺ Reset</button>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-6 pb-16 space-y-10">

        <!-- ─── THEME 1: Code & Hardware ─── -->
        <section>
            <div class="flex items-center gap-3 mb-5">
                <span class="text-[11px] tracking-[0.1em] uppercase px-3 py-1 rounded border font-mono whitespace-nowrap bg-[#2BE295] text-black">
                    Code &amp; Hardware
                </span>
                <div class="flex-1 border-t border-[#2a2f3d] self-center"></div>
            </div>

            <div class="space-y-4">
                <!-- Sentence 1 -->
                <div class="sentence-card" id="sc-1">
                    <span class="text-[#64748b] text-[11px] uppercase tracking-widest block mb-2">Zin 1</span>
                    Een
                    <span class="blank-slot empty" data-answer="compiler" id="b-1" ondragover="dragOver(event,this)" ondragleave="dragLeave(this)" ondrop="drop(event,this)"></span>
                    zet leesbare code om naar instructies die de computer begrijpt.
                </div>

                <!-- Sentence 2 -->
                <div class="sentence-card" id="sc-2">
                    <span class="text-[#64748b] text-[11px] uppercase tracking-widest block mb-2">Zin 2</span>
                    Het
                    <span class="blank-slot empty" data-answer="RAM" id="b-2" ondragover="dragOver(event,this)" ondragleave="dragLeave(this)" ondrop="drop(event,this)"></span>
                    is tijdelijk geheugen en wordt gewist zodra je de stroom uitschakelt.
                </div>

                <!-- Sentence 3 -->
                <div class="sentence-card" id="sc-3">
                    <span class="text-[#64748b] text-[11px] uppercase tracking-widest block mb-2">Zin 3</span>
                    Met
                    <span class="blank-slot empty" data-answer="git merge" id="b-3" ondragover="dragOver(event,this)" ondragleave="dragLeave(this)" ondrop="drop(event,this)"></span>
                    combineer je twee branches tot één versie in je repository.
                </div>

                <!-- Sentence 4 -->
                <div class="sentence-card" id="sc-4">
                    <span class="text-[#64748b] text-[11px] uppercase tracking-widest block mb-2">Zin 4</span>
                    Een
                    <span class="blank-slot empty" data-answer="bug" id="b-4" ondragover="dragOver(event,this)" ondragleave="dragLeave(this)" ondrop="drop(event,this)"></span>
                    is een fout in de code die voor onverwacht gedrag zorgt tijdens het uitvoeren.
                </div>
            </div>
        </section>

        <!-- ─── THEME 2: Beroepen & Nexed ─── -->
        <section>
            <div class="flex items-center gap-3 mb-5">
                <span class="text-[11px] tracking-[0.1em] uppercase px-3 py-1 rounded border font-mono bg-[#2BE295] text-black">
                    Beroepen &amp; Nexed
                </span>
                <div class="flex-1 border-t border-[#2a2f3d] self-center"></div>
            </div>

            <div class="space-y-4">
                <!-- Sentence 5 -->
                <div class="sentence-card" id="sc-5">
                    <span class="text-[#64748b] text-[11px] uppercase tracking-widest block mb-2">Zin 5</span>
                    Een
                    <span class="blank-slot empty" data-answer="DevOps engineer" id="b-5" ondragover="dragOver(event,this)" ondragleave="dragLeave(this)" ondrop="drop(event,this)"></span>
                    automatiseert het proces tussen het schrijven van code en het live zetten.
                </div>

                <!-- Sentence 6 -->
                <div class="sentence-card" id="sc-6">
                    <span class="text-[#64748b] text-[11px] uppercase tracking-widest block mb-2">Zin 6</span>
                    Bij
                    <span class="blank-slot empty" data-answer="peer-to-peer" id="b-6" ondragover="dragOver(event,this)" ondragleave="dragLeave(this)" ondrop="drop(event,this)"></span>
                    learning leer je van medestudenten in plaats van alleen van een leraar.
                </div>

                <!-- Sentence 7 -->
                <div class="sentence-card" id="sc-7">
                    <span class="text-[#64748b] text-[11px] uppercase tracking-widest block mb-2">Zin 7</span>
                    De
                    <span class="blank-slot empty" data-answer="backend" id="b-7" ondragover="dragOver(event,this)" ondragleave="dragLeave(this)" ondrop="drop(event,this)"></span>
                    developer zorgt voor de logica en dataopslag achter de schermen van een website.
                </div>
            </div>
        </section>

        <!-- ─── THEME 3: Abstract & Logica ─── -->
        <section>
            <div class="flex items-center gap-3 mb-5">
                <span class="text-[11px] tracking-[0.1em] uppercase px-3 py-1 rounded border font-mono bg-[#2BE295] text-black">
                    Abstract &amp; Logica
                </span>
                <div class="flex-1 border-t border-[#2a2f3d] self-center"></div>
            </div>

            <div class="space-y-4">
                <!-- Sentence 8 -->
                <div class="sentence-card" id="sc-8">
                    <span class="text-[#64748b] text-[11px] uppercase tracking-widest block mb-2">Zin 8</span>
                    Bij
                    <span class="blank-slot empty" data-answer="learn by doing" id="b-8" ondragover="dragOver(event,this)" ondragleave="dragLeave(this)" ondrop="drop(event,this)"></span>
                    leer je het meest door het gewoon zelf uit te proberen.
                </div>

                <!-- Sentence 9 -->
                <div class="sentence-card" id="sc-9">
                    <span class="text-[#64748b] text-[11px] uppercase tracking-widest block mb-2">Zin 9</span>
                    Het internet stuurt data als kleine pakketjes via een netwerk van
                    <span class="blank-slot empty" data-answer="servers" id="b-9" ondragover="dragOver(event,this)" ondragleave="dragLeave(this)" ondrop="drop(event,this)"></span>
                    over de hele wereld.
                </div>

                <!-- Sentence 10 -->
                <div class="sentence-card" id="sc-10">
                    <span class="text-[#64748b] text-[11px] uppercase tracking-widest block mb-2">Zin 10</span>
                    Een
                    <span class="blank-slot empty" data-answer="algoritme" id="b-10" ondragover="dragOver(event,this)" ondragleave="dragLeave(this)" ondrop="drop(event,this)"></span>
                    is een stap-voor-stap plan dat een computer volgt om een probleem op te lossen.
                </div>
            </div>
        </section>

        <!-- ─── WORD BANK ─── -->
        <section>
            <div class="flex items-center gap-3 mb-5">
                <span class="text-[11px] tracking-[0.1em] uppercase px-3 py-1 rounded border font-mono  text-black  bg-[#2BE295]">
                    Woordenbank — sleep naar de lege plek
                </span>
                <div class="flex-1 border-t border-[#2a2f3d] self-center"></div>
            </div>

            <div class="flex flex-wrap gap-3" id="word-bank">
                <div class="word-chip bg-[#1a1f2e] border border-[#2a2f3d] rounded-lg px-4 py-2 text-[13px] font-bold text-slate-100 font-mono"
                    draggable="true" data-word="compiler" id="w-compiler">compiler</div>

                <div class="word-chip bg-[#1a1f2e] border border-[#2a2f3d] rounded-lg px-4 py-2 text-[13px] font-bold text-slate-100 font-mono"
                    draggable="true" data-word="RAM" id="w-RAM">RAM</div>

                <div class="word-chip bg-[#1a1f2e] border border-[#2a2f3d] rounded-lg px-4 py-2 text-[13px] font-bold text-slate-100 font-mono"
                    draggable="true" data-word="git merge" id="w-git-merge">git merge</div>

                <div class="word-chip bg-[#1a1f2e] border border-[#2a2f3d] rounded-lg px-4 py-2 text-[13px] font-bold text-slate-100 font-mono"
                    draggable="true" data-word="bug" id="w-bug">bug</div>

                <div class="word-chip bg-[#1a1f2e] border border-[#2a2f3d] rounded-lg px-4 py-2 text-[13px] font-bold text-slate-100 font-mono"
                    draggable="true" data-word="DevOps engineer" id="w-devops">DevOps engineer</div>

                <div class="word-chip bg-[#1a1f2e] border border-[#2a2f3d] rounded-lg px-4 py-2 text-[13px] font-bold text-slate-100 font-mono"
                    draggable="true" data-word="peer-to-peer" id="w-p2p">peer-to-peer</div>

                <div class="word-chip bg-[#1a1f2e] border border-[#2a2f3d] rounded-lg px-4 py-2 text-[13px] font-bold text-slate-100 font-mono"
                    draggable="true" data-word="backend" id="w-backend">backend</div>

                <div class="word-chip bg-[#1a1f2e] border border-[#2a2f3d] rounded-lg px-4 py-2 text-[13px] font-bold text-slate-100 font-mono"
                    draggable="true" data-word="learn by doing" id="w-lbd">learn by doing</div>

                <div class="word-chip bg-[#1a1f2e] border border-[#2a2f3d] rounded-lg px-4 py-2 text-[13px] font-bold text-slate-100 font-mono"
                    draggable="true" data-word="servers" id="w-servers">servers</div>

                <div class="word-chip bg-[#1a1f2e] border border-[#2a2f3d] rounded-lg px-4 py-2 text-[13px] font-bold text-slate-100 font-mono"
                    draggable="true" data-word="algoritme" id="w-algoritme">algoritme</div>

                <!-- 2 distractors -->
                <div class="word-chip bg-[#1a1f2e] border border-[#2a2f3d] rounded-lg px-4 py-2 text-[13px] font-bold text-slate-100 font-mono"
                    draggable="true" data-word="frontend" id="w-frontend">frontend</div>

                <div class="word-chip bg-[#1a1f2e] border border-[#2a2f3d] rounded-lg px-4 py-2 text-[13px] font-bold text-slate-100 font-mono"
                    draggable="true" data-word="firewall" id="w-firewall">firewall</div>
            </div>
        </section>
    </div>

    <!-- CELEBRATE OVERLAY -->
    <div class="celebrate fixed inset-0 bg-black/90 z-[100] flex-col items-center justify-center text-center px-8"
        id="celebrate">
        <div class="confetti-pop text-7xl">🎉</div>
        <h1 class="font-syne text-3xl font-extrabold mt-6 text-[#2BE295]">ALLE ZINNEN COMPLEET!</h1>
        <p class="text-[#64748b] font-mono mt-3 text-[13px] max-w-sm leading-relaxed">
            Alle lege plekken correct ingevuld. Je beheerst de taal van de tech!
        </p>
        <button
            class="font-mono text-sm bg-transparent border border-[#2a2f3d] text-[#64748b] px-7 py-2.5 rounded-md tracking-wider cursor-pointer mt-8 transition-colors hover:border-red-500 hover:text-red-500"
            onclick="resetGame(); document.getElementById('celebrate').classList.remove('show')">↺ Speel opnieuw</button>
    </div>

    <script src="zinnen.js"></script>
</body>

</html>