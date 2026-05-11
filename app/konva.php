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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $enteredCode = $_POST['code'];
    $correctCode = 'ESCAPE123';
    $elapsedTime = isset($_POST['elapsed_time']) ? intval($_POST['elapsed_time']) : 0;

    $isCorrect = ($enteredCode === $correctCode);

    $stmt2 = $pdo->prepare("INSERT INTO final_codes (session_id, entered_code, correct) VALUES (:session_id, :code, :correct)");
    $stmt2->bindParam(':session_id', $sessionId);
    $stmt2->bindParam(':code', $enteredCode);
    $stmt2->bindValue(':correct', $isCorrect, PDO::PARAM_BOOL);
    $stmt2->execute();


    if ($isCorrect) {
        $stmt3 = $pdo->prepare("UPDATE sessions SET
        finished_at = NOW(),
        duration_sec = :duration,
        completed = TRUE
        WHERE id = :session_id");

        $stmt3->bindParam(':session_id', $sessionId);
        $stmt3->bindParam(':duration', $elapsedTime, PDO::PARAM_INT);
        $stmt3->execute();

        header("Location: result.php?session_id=" . $sessionId);
        exit();
    }
}
?>

<!doctype html>
<html lang="nl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- <link rel="stylesheet" href="style.css" /> -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Simple Skill Tree</title>
</head>

<body
    class="bg-black min-h-screen flex flex-col items-center justify-center overflow-hidden gap-y-15 font-['JetBrains_Mono',monospace]">
    <div style="color: white;">
        <h1> Team name: <?= $session['team_name'] ?></h1>
    </div>
    <div class="text-4xl text-white text-center">
        <h1>jouw teamtijd</h1>
        <span id="timer">12:52:20</span>
    </div>
    <div class="flex items-center">
        <a href="./riddles.php" class="flex flex-col items-center gap-3 z-10">
            <div
                class="w-20 h-20 rounded-2xl bg-[#16754D] flex items-center justify-center shadow-lg shadow-[#2BE295]/30 hover:scale-105 transition">
                <img src="img/icons/check.svg" class="w-9 h-9" alt="" />
            </div>
            <span class="text-white text-sm font-semibold"> PHP Beginner </span>
        </a>
        <div class="w-24 h-1 bg-[#2BE295] mx-4 rounded-full"></div>
        <a href="./zinnen.php" class="flex flex-col items-center gap-3 z-10">
            <div
                class="w-20 h-20 rounded-2xl bg-[#16754D] flex items-center justify-center shadow-lg shadow-[#2BE295]/30 hover:scale-105 transition">
                <img src="img/icons/check.svg" class="w-9 h-9" alt="" />
            </div>
            <span class="text-white text-sm font-semibold"> PHP Novice </span>
        </a>
        <div class="w-24 h-1 bg-[#2BE295] mx-4 rounded-full"></div>
        <button class="flex flex-col items-center gap-3 z-10">
            <div
                class="w-20 h-20 rounded-2xl bg-[#16754D] flex items-center justify-center shadow-lg shadow-[#2BE295]/30 hover:scale-105 transition">
                <img src="img/icons/check.svg" class="w-9 h-9" alt="" />
            </div>
            <span class="text-white text-sm font-semibold"> PHP Web </span>
        </button>
        <div class="w-24 h-1 bg-[#2BE295] mx-4 rounded-full"></div>
        <button class="flex flex-col items-center gap-3 z-10">
            <div
                class="w-20 h-20 rounded-2xl bg-[#16754D] flex items-center justify-center shadow-lg shadow-[#2BE295]/30 hover:scale-105 transition">
                <img src="img/icons/check.svg" class="w-9 h-9" alt="" />
            </div>
            <span class="text-white text-sm font-semibold"> Database PDO </span>
        </button>
        <div class="w-24 h-1 bg-[#2BE295] mx-4 rounded-full"></div>
        <button class="flex flex-col items-center gap-3 z-10">
            <div
                class="w-20 h-20 rounded-2xl bg-[#16754D] flex items-center justify-center shadow-lg shadow-[#2BE295]/30 hover:scale-105 transition">
                <img src="img/icons/check.svg" class="w-9 h-9" alt="" />
            </div>
            <span class="text-white text-sm font-semibold"> HTML/CSS </span>
        </button>
        <div class="w-24 h-1 bg-[#2BE295] mx-4 rounded-full"></div>
        <button class="flex flex-col items-center gap-3 z-10">
            <div
                class="w-20 h-20 rounded-2xl bg-[#16754D] flex items-center justify-center shadow-lg shadow-[#2BE295]/30 hover:scale-105 transition">
                <img src="img/icons/check.svg" class="w-9 h-9" alt="" />
            </div>
            <span class="text-white text-sm font-semibold"> PHP Together </span>
        </button>
    </div>
    <div class="text-4xl text-white text-center">
        <form class="flex flex-col gap-y-3" method="post">
            <label for="code">Los het raadsel op</label>
            <input type="text" name="code" id="code" class="border-2 border-white rounded-sm text-white p-2" />
            <input type="submit" value="submit" class="bg-[#2BE295] rounded-sm" />
        </form>
    </div>
    <script>
        const sessionId = <?= $sessionId ?>;
    </script>
    <script src="script.js"></script>
</body>

</html>