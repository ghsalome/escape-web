<?php
include_once 'db/db.conn.php';

$query = $pdo->query("SELECT * FROM teams")
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="style.css" rel="stylesheet">
    <title>Escape room - Noorderpoort</title>
</head>

<body>
    <h1 class="text-3xl font-bold underline">
        Hello world!
    </h1>
    <form action="formHandling.php" method="post">
        <input type="text" name="team_name" id="team" placeholder="Team name..." required>
        <input type="text" name="player_one" id="player_one" placeholder="Player 1" required>
        <input type="text" name="player_two" id="player_two" placeholder="Player 2 (not required)">
        <input type="text" name="player_three" id="player_three" placeholder="Player 3 (not required)">
        <input type="text" name="player_four" id="player_four" placeholder="Player 4 (not required)">
        <button type="submit">Submit</button>
    </form>


    <?php while ($teams = $query->fetch(PDO::FETCH_ASSOC)) : ?>
        Team name: <?= $teams['team_name'] ?> <br>
        Player 1: <?= $teams['player_one'] ?> <br> <br>
        <?php if (!empty($teams['player_two'])): ?>
            Player 2: <?= $teams['player_two'] ?> <br>
        <?php endif ?>
        <?php if (!empty($teams['player_three'])): ?>
            Player 3: <?= $teams['player_three'] ?> <br>
        <?php endif ?>
        <?php if (!empty($teams['player_four'])): ?>
            Player 4: <?= $teams['player_four'] ?> <br>
        <?php endif ?>
    <?php endwhile ?>
</body>

</html>