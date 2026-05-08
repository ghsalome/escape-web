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
    <h2>U got it in <?= $session['duration_sec'] ?> Seconds!</h2>

    <a href="/index.php">Make new team</a>
</body>

</html>