<?php
session_start();
include "../verificarSessao.php";
include "../banco.php";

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
                    Posição
                </th>

                <th>
                    Nickname
                </th>

                <th>
                    Tamanho do Tabuleiro
                </th>

                <th>
                    Número de bombas
                </th>
                <th>
                    Tempo
                </th>

            </tr>

            <?php
            $bd = acessarBanco();
            $sname = 'localhost';
            $dbname = "campoMinado";
            $uname = 'root';
            $pwd = '';

            $con = mysqli_connect($sname, $uname, $pwd);

            mysqli_select_db($con, $dbname);

            $query = sprintf('SELECT U.username, R.tam_x, R.tam_y, R.qtd_bombas, R.tempo FROM users as U, resultados as R where U.id = R.id_jogador and R.vitoria = 1 order by (R.tam_x * R.tam_y), R.qtd_bombas desc  limit 10');

            $dados = mysqli_query($con, $query) or die(mysqli_error($con));

            $linha = mysqli_fetch_assoc($dados);

            $total = mysqli_num_rows($dados);

            if ($total > 0) {
                do {
                    $cont = 1;
            ?>  
                   
                    <tr>
                    <td><?= $cont; ?> </td>
                    <td> <?= $linha['username'] ?></td>
                    <td> <?= $linha['tam_x'] * $linha['tam_y'] ?></td>
                    <td> <?= $linha['qtd_bombas'] ?></td>
                    <td> <?= $linha['tempo'] ?></td>
                    </tr>
            <?php
                     $cont++;
                } while ($linha = mysqli_fetch_assoc($dados));
            }


            ?>
        </table>
    </div>
</body>

</html>