<?php
include_once 'db/db.conn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $stmt = $pdo->prepare("INSERT INTO teams (team_name, player_one, player_two, player_three, player_four)
        VALUES (:team_name, :player_one, :player_two, :player_three, :player_four)");


        $stmt->bindParam(':team_name', $_POST['team_name']);
        $stmt->bindParam(':player_one', $_POST['player_one']);
        $stmt->bindParam(':player_two', $_POST['player_two']);
        $stmt->bindParam(':player_three', $_POST['player_three']);
        $stmt->bindParam(':player_four', $_POST['player_four']);

        $stmt->execute();


        header("Location: index.php");
        exit();
    } catch (PDOException $e) {
        echo "Error updating series: " . $e->getMessage();
    }
}
