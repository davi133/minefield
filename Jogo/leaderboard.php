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


         <?php
            $pdo = acessarBanco();
            
            $statement = $pdo->prepare("SELECT U.username, R.tam_x, R.tam_y, R.qtd_bombas, R.tempo FROM users AS U, resultados AS R WHERE U.id = R.id_jogador  AND 
                R.modalidade <> :modalidade AND R.vitoria = :vitoria order by (R.tam_x * R.tam_y) DESC, R.qtd_bombas DESC LIMIT 10");



         $statement->execute([
                    'vitoria' => 1,
                    'modalidade' => "R",
                ]);



          $cont = 1;
            ?>


 
   
        <table id="historico">
            <tr>

                <th>
                    Posição

                </th>

                <th>
                    Nickname
                </th>



 <th>
                    Tamanho do Tabuleiro X
                </th>


<th>
                    Tamanho do Tabuleiro Y
                </th>


 <th>
                    Número de bombas
                </th>


                 <th>
                    Tempo
                </th>

                  </tr>

                  <tr>


  <?php while($row = $statement->fetch(PDO::FETCH_ASSOC)) : ?>                  

<td>
                <?php  echo $cont; ?> 
                </td>

                <td>
                <?php echo htmlspecialchars($row['username']); ?>
                </td>

               


                 <td>
                <?php echo htmlspecialchars($row['tam_x']); ?>
                </td>





                 <td>
                <?php echo htmlspecialchars($row['tam_y']); ?>
                </td>
               

                <td>

                    <?php echo htmlspecialchars($row['qtd_bombas']); ?>
                </td>


               

                 <td>

                    <?php echo htmlspecialchars($row['tempo']); ?>
                        
                </td>

          </tr>
<?php  $cont ++; ?>          
<?php endwhile; ?>
           
        </table>
    </div>
</body>

</html>
