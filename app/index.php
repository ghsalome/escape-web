<?php
include_once 'db/db.conn.php';

$query = $pdo->query("SELECT t.*, s.duration_sec, ROW_NUMBER() OVER (ORDER BY ISNULL(s.duration_sec) ASC, s.duration_sec ASC) as position FROM teams t JOIN sessions s ON t.id = s.team_id ORDER BY ISNULL(s.duration_sec) ASC, s.duration_sec ASC");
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
    <form action="formHandling.php" method="post">
        <input type="text" name="team_name" id="team" placeholder="Team name..." required>
        <input type="text" name="player_one" id="player_one" placeholder="Player 1" required>
        <input type="text" name="player_two" id="player_two" placeholder="Player 2 (not required)">
        <input type="text" name="player_three" id="player_three" placeholder="Player 3 (not required)">
        <input type="text" name="player_four" id="player_four" placeholder="Player 4 (not required)">
        <button type="submit">Submit</button>
    </form>

    <h2>Leaderboard</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Placement</th>
                <th>Team</th>
                <th>Duration</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($team = $query->fetch(PDO::FETCH_ASSOC)) : ?>
                <tr>
                    <td>#<?= $team['position'] ?></td>
                    <td>
                        <details>
                            <summary><?= $team['team_name'] ?></summary>
                            <ul>
                                <li>Player 1: <?= $team['player_one'] ?></li>
                                <?php if (!empty($team['player_two'])): ?>
                                    <li>Player 2: <?= $team['player_two'] ?></li>
                                <?php endif ?>
                                <?php if (!empty($team['player_three'])): ?>
                                    <li>Player 3: <?= $team['player_three'] ?></li>
                                <?php endif ?>
                                <?php if (!empty($team['player_four'])): ?>
                                    <li>Player 4: <?= $team['player_four'] ?></li>
                                <?php endif ?>
                            </ul>
                        </details>
                    </td>
                    <td><?= $team['duration_sec'] ?>s</td>
                </tr>
            <?php endwhile ?>
        </tbody>
    </table>
</body>

</html>