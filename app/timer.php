<?php
include_once 'db/db.conn.php';

if (!isset($_GET['session_id'])) {
    header("Location: index.php");
    exit();
}

$sessionId = $_GET['session_id'];


$stmt = $pdo->prepare("SELECT started_at FROM sessions WHERE id = :session_id");
$stmt->bindParam(':session_id', $sessionId);
$stmt->execute();

$session = $stmt->fetch(PDO::FETCH_ASSOC);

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

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Timer - Noorderpoort</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>⏱ Timer</h1>
    <div>00:00</div>
    <div>Game Over!</div>

    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && !($enteredCode === 'ESCAPE123')): ?>
        <p style="color:red;">Incorrecte code, probeer opnieuw!</p>
    <?php endif ?>

    <form method="POST">
        <input type="text" name="code" placeholder="Voer de code in..." required>
        <button type="submit">Controleer</button>
    </form>

    <!-- make timer work with javascript -->
    <script src="script.js"></script>
</body>

</html>