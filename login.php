<?php
 session_start();
 
$email = $password = "";
$email_err = $password_err = $login_err = "";


if(empty(trim($_POST["email"]))){
        $email_err = "Digite o e-mail.";
    } else{
        $email = trim($_POST["email"]);
    }
    
    if(empty(trim($_POST["password"]))){
        $password_err = "Digite a senha.";
    } else{
        $password = trim($_POST["password"]);
    }

if(isset($_SESSION["login"]) && $_SESSION["login"] === true){
    header("location: JOGO.html");
    exit;
}

    const host = 'localhost';
    const dbname = 'users';
    const user = 'myuser';
    const senha = 'mypassword';

    try {
        $pdo = new PDO('mysql:host='.host.';dbname='.dbname.'', user, senha, [PDO::MYSQL_ATTR_INIT_COMMAND =>  "SET NAMES 'UTF8'"]);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //Vai mostrar erros caso exista.
    }catch (Exception $e) { /*Pegue a exception e coloque na variável $e */
        echo 'Erro ao conectar ao banco de dados';
        echo $e;
    } 


 if(isset($_POST['acao'])){
        $usuario = $_POST['email'];
        $senha = $_POST['password'];

        $sql = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $sql->execute([$usuario]);
  

    if($sql->rowCount() == 1){
            $info = $sql->fetch();

            if($senha == $info['password']){
                $_SESSION['login'] = true; //Se for true então o usuário pode ficar logado.
                $_SESSION['id'] = $info['id']; //Recuperamos o id.
                $_SESSION['usuario'] = $info['email']; //Recuperamos o usuário.
                header("Location: JOGO.html");  //Redirecionamos o usuário para uma página privada que somente usuários logados podem acessar.
                die();
            }
            else{
               $login_err = "Usuário ou senha inválido";
            }
        }
        else{
           $login_err = "Usuário não encontrado";
        }

  }

/*
session_start();
 
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: JOGO.html");
    exit;
}


include('config.php');
$email = $password = "";
$email_err = $password_err = $login_err = "";



if($_SERVER["REQUEST_METHOD"] == "POST"){

if(empty(trim($_POST["email"]))){
        $email_err = "Digite o e-mail.";
    } else{
        $email = trim($_POST["email"]);
    }
    
    if(empty(trim($_POST["password"]))){
        $password_err = "Digite a senha.";
    } else{
        $password = trim($_POST["password"]);
    }



if(empty($email_err) && empty($password_err)){


try {

$conn = new PDO("mysql:host=localhost;dbname=users", "myuser", "mypassword");

  $sql = $PDO->prepare("SELECT id, email, password FROM users WHERE email = ?");
  $sql->execute([$email]);


}

catch(PDOException $e){
echo "Ocorreu um erro: " . $e->getMessage();
}

  if($sql->rowCount() == 1){
            $info = $sql->fetch();
        }else{
            echo '<div class="box_erro_login"><p><i class="fas fa-exclamation-circle"></i> Usuário não encontrado.</p></div>';
        }


 if(password_verify($password, $info['password'])){


                            session_start();
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["email"] = $email;                                 
                            header("location: JOGO.html");


 }

 else

 {

    $login_err = "Usuário ou senha inválido";
 }


//$conn = new PDO("mysql:host=localhost;dbname=users", "myuser", "mypassword");
//$sql = "SELECT id, email, password FROM users WHERE email = . $email .";
//$result = $PDO->query( $sql );
//$rows = $result->fetchAll( PDO::FETCH_ASSOC );




}



}


/* 
require_once "config.php";
 
$email = $password = "";
$email_err = $password_err = $login_err = "";
 
if($_SERVER["REQUEST_METHOD"] == "POST"){
 
    if(empty(trim($_POST["email"]))){
        $email_err = "Digite o e-mail.";
    } else{
        $email = trim($_POST["email"]);
    }
    
    if(empty(trim($_POST["password"]))){
        $password_err = "Digite a senha.";
    } else{
        $password = trim($_POST["password"]);
    }
    
    if(empty($email_err) && empty($password_err)){
        $sql = "SELECT id, email, password FROM users WHERE email = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            
            $param_email = $email;
            
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1){                    
                    mysqli_stmt_bind_result($stmt, $id, $email, $password2);
                    if(mysqli_stmt_fetch($stmt)){
                        if($password == $password2){
                            session_start();
                            
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["email"] = $email;                            
                            
                            header("location: JOGO.html");
                        } else{
                            $login_err = "Usuário ou senha inválido";
                        }
                    }
                } else{
                    $login_err = "Usuário ou senha inválido";
                }
            } else{
                echo "erro";
            }

            mysqli_stmt_close($stmt);
        }
    }
    
    mysqli_close($link);
}


*/
?>
<!DOCTYPE html>
<html lang="br">

    <head>
        <title>🔒 Login </title>
        <meta charset="utf-8"/>
        <link rel="shortcut icon" href="icon.png" type="image/x-icon">
         <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <link rel="stylesheet" type="text/css" href="login.css" />
    </head>
    
    <body>


        <form id = "panel" class = "window" method="post">
        <div class ="title-bar">
            <h2 >Fazer Login</h2>


        </div>

        <?php 
        if(!empty($login_err)){
            echo '<div class="alert alert-danger">' . $login_err . '</div>';
        }        
        ?>

            <br/>
            <label>
                E-mail:
            </label>
            <br>
            <input type="text" name="email" placeholder="exemplo@email.com" c>
            <br><br>
            <label>
                Senha:
            </label>
            <br>
            <input type="password" placeholder="*******" name="password" >
            <br><br><br>
            <!--Será mudado para botão quando implementado javascript-->
            <input type="submit" id="botaolink" value="Login" name="acao">
            <br><br>
            <a href="cadastro.php">Criar Conta</a>
            
        </form>
        
        
        
    </body>
    
    

</html>
