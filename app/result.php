<?php
session_start();
include_once 'db/db.conn.php';

if (!isset($_SESSION['session_id'])) {
    header("Location: index.php");
    exit();
}

$sessionId = $_SESSION['session_id'];


$stmt = $pdo->prepare("SELECT s.started_at, s.team_id, s.duration_sec, t.team_name FROM sessions s JOIN teams t ON s.team_id = t.id WHERE s.id = :session_id");
$stmt->bindParam(':session_id', $sessionId);
$stmt->execute();

$session = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$session) {
    header("Location: index.php");
    exit();
}

$stmt2 = $pdo->prepare("SELECT COUNT(*) + 1 as position FROM sessions WHERE duration_sec < :duration AND duration_sec IS NOT NULL");
$stmt2->bindParam(':duration', $session['duration_sec']);
$stmt2->execute();
$position = $stmt2->fetch(PDO::FETCH_ASSOC)['position'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result - Noorderpoort</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../input.css">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;700;800&display=swap" rel="stylesheet" />

</head>

<body class="bg-[#0f1117] text-slate-200 min-h-screen flex items-center justify-center p-8 font-mono">

    <div
        class="text-center max-w-xl w-full rounded-2xl border border-[#2BE295]/20 bg-gradient-to-br from-[#2BE295]/5 to-[#16754D]/5 p-12 shadow-[0_0_30px_rgba(43,226,149,0.1)]">

        <!-- Emoji -->
        <div class="text-7xl mb-8 animate-bounce">
            🎉
        </div>

        <!-- Title -->
        <h1
            class="text-5xl font-extrabold mb-6 bg-gradient-to-r from-[#2BE295] to-[#16754D] bg-clip-text text-transparent"
            style="font-family: 'Syne', sans-serif;">
            ESCAPE SUCCESSFUL!
        </h1>

        <!-- Team -->
        <p class="text-slate-400 text-lg mb-6 tracking-wide">
            Team:
            <span class="text-white font-bold">
                <?= htmlspecialchars($session['team_name']) ?>
            </span>
        </p>

        <!-- Ranking -->
        <div
            class="inline-block bg-[#2BE295] text-[#0f1117] font-bold text-lg px-6 py-3 rounded-xl tracking-wider mb-8">
            RANKING: #<?= $position ?>
        </div>

        <!-- Time -->
        <div
            class="text-6xl font-bold text-[#2BE295] mb-8 drop-shadow-[0_0_20px_rgba(43,226,149,0.3)]">
            <?= $session['duration_sec'] ?>s
        </div>

        <!-- Note -->
        <p class="text-slate-500 italic mb-10">
            You completed the escape room!
        </p>

        <!-- Button -->
        <a
            href="/index.php"
            class="inline-block bg-gradient-to-r from-[#2BE295] to-[#16754D] text-[#0f1117] font-bold px-8 py-4 rounded-xl tracking-wide transition hover:-translate-y-1 hover:shadow-[0_0_30px_rgba(43,226,149,0.4)]">
            Start New Game
        </a>

    </div>

    <script>
        const sessionId = new URLSearchParams(window.location.search).get("session_id");

        if (sessionId) {
            localStorage.removeItem("elapsedSeconds_" + sessionId);
        }
    </script>

</body>

</html>