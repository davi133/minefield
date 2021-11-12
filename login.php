<?php
session_start();
 
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: JOGO.html");
    exit;
}
 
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


        <form id = "panel" class = "window" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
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
            <input type="text" name="email" placeholder="exemplo@email.com" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $email; ?>">
            <span class="invalid-feedback"><?php echo $email_err; ?></span>
            <br><br>
            <label>
                Senha:
            </label>
            <br>
            <input type="password" placeholder="*******" name="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>">
             <span class="invalid-feedback"><?php echo $password_err; ?></span>
            <br><br><br>
            <!--Será mudado para botão quando implementado javascript-->
            <input type="submit" id="botaolink" value="Login">
            <br><br>
            <a href="cadastro.php">Criar Conta</a>
            
        </form>
        
        
        
    </body>
    
    

</html>
