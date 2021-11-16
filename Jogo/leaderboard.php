<?php 
session_start();
include "../verificarSessao.php"

?>

<!DOCTYPE html>
<html lang="br">

<head>
    <title>📋 Ranking</title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="leaderboard.css">
    <link rel="stylesheet" href="../estilo_basico.css">
    <link rel="shortcut icon" href="../icon.png" type="image/x-icon">
</head>

<body>
    <?php
    $_GET['AQUI'] = 'leaderboard';
    include '../nav.php';
    ?>

    <br>
    <br>
    <div id="body_leader" class="window">
        <div class="title-bar">
            <h2 id="ModoDeJogo">Leaderboard</h2>
        </div>
        <br>

        <table id="historico">
            <tr>

                <th>
                    Position
                </th>

                <th>
                    Nickname
                </th>

                <th>
                    Score
                </th>

                <th>
                    Wins
                </th>

                <th>
                    Loses
                </th>

            </tr>

            <tr>

                <td> POSITION... </td>
                <td> NICKNAME... </td>
                <td> SCORE... </td>
                <td> WINS... </td>
                <td> LOSES... </td>


            </tr>

            <tr>
                <td> POSITION... </td>
                <td> NICKNAME... </td>
                <td> SCORE... </td>
                <td> WINS... </td>
                <td> LOSES... </td>


            </tr>

            <tr>
                <td> POSITION... </td>
                <td> NICKNAME... </td>
                <td> SCORE... </td>
                <td> WINS... </td>
                <td> LOSES... </td>


            </tr>

            <tr>
                <td> POSITION... </td>
                <td> NICKNAME... </td>
                <td> SCORE... </td>
                <td> WINS... </td>
                <td> LOSES... </td>


            </tr>

            <tr>
                <td> POSITION... </td>
                <td> NICKNAME... </td>
                <td> SCORE... </td>
                <td> WINS... </td>
                <td> LOSES... </td>


            </tr>
        </table>
    </div>
</body>

</html>