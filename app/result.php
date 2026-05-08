<?php
include_once 'db/db.conn.php';

if (!isset($_GET['session_id'])) {
    header("Location: index.php");
    exit();
}

$sessionId = $_GET['session_id'];


$stmt = $pdo->prepare("SELECT s.started_at, s.team_id, s.duration_sec, t.team_name FROM sessions s JOIN teams t ON s.team_id = t.id WHERE s.id = :session_id");
$stmt->bindParam(':session_id', $sessionId);
$stmt->execute();

$session = $stmt->fetch(PDO::FETCH_ASSOC);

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
</head>

<body>
    <h1>Congrats you made it!</h1>
    <h1>Je staat op plek <?= $position ?>!</h1>
    <h2>U got it in <?= $session['duration_sec'] ?> Seconds!</h2>

    <a href="/index.php">Make new team</a>
</body>

</html>