<html>

<body>
    <?php


    if (isset($_SESSION["login"]) && ($_SESSION["login"] == true)) {
        include "../banco.php";
        $pdo = acessarBanco();
        $sql = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $sql->execute([$_SESSION["id"]]);
        if ($sql->rowCount()==0)
        {
            header("location: ../Conta/login.php");
            exit;
        }

    }
    else
    {
        header("location: ../Conta/login.php");
        exit;
    }
    ?>


</body>

</html>