<?php 

function acessarBanco()
{
    $sname = 'localhost';
    $dbname = 'campoMinado';
    $uname = 'root';
    $pwd = '';

    try{
    $conn = new PDO("mysql:host=$sname;", $uname, $pwd);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec("CREATE DATABASE IF NOT EXISTS $dbname;");
    $conn->exec("USE $dbname;");
    $conn->exec('CREATE TABLE IF NOT EXISTS users ( 
        id int unsigned primary key AUTO_INCREMENT, 
        nome_completo varchar (30) not null, 
        username varchar (30) default null,
        email varchar (40) not null,
        senha varchar (30) not null,
        data_de_nascimento DATE not null, 
        cpf varchar(14) not null);');
    $conn->exec('CREATE TABLE IF NOT EXISTS resultados
    (
        id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
        id_jogador INT UNSIGNED NOT NULL,
        CONSTRAINT  fk_resultado_user FOREIGN KEY (id_jogador) REFERENCES users(id),
        tam_x TINYINT UNSIGNED NOT NULL,
        tam_y TINYINT UNSIGNED NOT NULL,
        qtd_bombas SMALLINT NOT NULL,
        tempo TIME(3) NOT NULL DEFAULT \'00:00:00.000\',
        modalidade VARCHAR(1) NOT NULL DEFAULT \'N\', /*N=normal, R=rivotril */
        vitoria TINYINT NOT NULL
    );');
    }
    catch(PDOException $e)
    {
        echo 'Erro ao conectar ao banco de dados<br/>';
        echo $e;
    }
    return $conn;
}


?>