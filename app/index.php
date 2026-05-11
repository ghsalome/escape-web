<?php
session_start();
include_once 'db/db.conn.php';

$query = $pdo->query("SELECT t.*, s.duration_sec, ROW_NUMBER() OVER (ORDER BY ISNULL(s.duration_sec) ASC, s.duration_sec ASC) as position FROM teams t JOIN sessions s ON t.id = s.team_id ORDER BY ISNULL(s.duration_sec) ASC, s.duration_sec ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> -->
    <link rel="stylesheet" href="style.css">
    <title>Escape room - Noorderpoort</title>
</head>

<body class="bg-[#0f1117] text-white min-h-screen font-mono">

    <div class="max-w-5xl mx-auto px-6 py-10">

        <!-- HEADER -->
        <div class="mb-10">
            <p class="text-[#2BE295] uppercase tracking-[0.2em] text-xs mb-2">
                // Escape Room
            </p>

            <h1 class="text-4xl font-extrabold">
                <span class="text-[#2BE295]">Leaderboard</span>
                <span class="text-[#16754D]">& Teams</span>
            </h1>
        </div>

        <!-- FORM -->
        <form
            action="formHandling.php"
            method="post"
            class="bg-[#1a1f2e] border border-slate-700 rounded-2xl p-6 space-y-4 mb-10">

            <div class="grid md:grid-cols-2 gap-4">

                <input
                    type="text"
                    name="team_name"
                    placeholder="Team name..."
                    required
                    class="bg-[#0f1117] border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-[#2BE295]">

                <input
                    type="text"
                    name="player_one"
                    placeholder="Player 1"
                    required
                    class="bg-[#0f1117] border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-[#2BE295]">

                <input
                    type="text"
                    name="player_two"
                    placeholder="Player 2 (optional)"
                    class="bg-[#0f1117] border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-[#2BE295]">

                <input
                    type="text"
                    name="player_three"
                    placeholder="Player 3 (optional)"
                    class="bg-[#0f1117] border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-[#2BE295]">

                <input
                    type="text"
                    name="player_four"
                    placeholder="Player 4 (optional)"
                    class="bg-[#0f1117] border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-[#2BE295]">

            </div>

            <button
                type="submit"
                class="bg-[#16754D] hover:bg-[#2BE295] hover:text-black transition px-6 py-3 rounded-lg font-bold">
                Submit Team
            </button>

        </form>

        <!-- LEADERBOARD -->
        <div class="bg-[#1a1f2e] border border-slate-700 rounded-2xl overflow-hidden">

            <div class="p-6 border-b border-slate-700">
                <h2 class="text-2xl font-bold text-[#2BE295]">
                    Leaderboard
                </h2>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-[#151922] text-slate-400 uppercase text-sm tracking-wider">
                        <tr>
                            <th class="text-left p-4">Placement</th>
                            <th class="text-left p-4">Team</th>
                            <th class="text-left p-4">Duration</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($team = $query->fetch(PDO::FETCH_ASSOC)) : ?>

                            <tr class="border-t border-slate-700 hover:bg-[#1f2535] transition">

                                <td class="p-4 font-bold text-[#2BE295]">
                                    #<?= $team['position'] ?>
                                </td>

                                <td class="p-4">

                                    <details class="cursor-pointer">

                                        <summary class="font-semibold">
                                            <?= $team['team_name'] ?>
                                        </summary>

                                        <ul class="mt-3 space-y-1 text-slate-400 text-sm">

                                            <li>
                                                Player 1:
                                                <?= $team['player_one'] ?>
                                            </li>

                                            <?php if (!empty($team['player_two'])): ?>
                                                <li>
                                                    Player 2:
                                                    <?= $team['player_two'] ?>
                                                </li>
                                            <?php endif ?>

                                            <?php if (!empty($team['player_three'])): ?>
                                                <li>
                                                    Player 3:
                                                    <?= $team['player_three'] ?>
                                                </li>
                                            <?php endif ?>

                                            <?php if (!empty($team['player_four'])): ?>
                                                <li>
                                                    Player 4:
                                                    <?= $team['player_four'] ?>
                                                </li>
                                            <?php endif ?>

                                        </ul>

                                    </details>

                                </td>

                                <?php if ($team['duration_sec'] == null): ?>
                                    <td class="p-4 text-[#595f5c] font-extralight">
                                        null
                                    </td>
                                <?php endif ?>

                                <td class="p-4 text-[#2BE295] font-bold">
                                    <?= $team['duration_sec'] ?>s
                                </td>

                            </tr>

                        <?php endwhile ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>