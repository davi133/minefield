<?php

$username = $password = $nome = $email = $data = $cpf = "";
$username_err = $password_err = "";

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
   

 if(empty(trim($_POST["username"]))){
        $username_err = "Digite o usuário";
    } elseif(!preg_match('/^[a-zA-Z0-9_]+$/', trim($_POST["username"]))){
        $username_err = "O usuário só pode conter número, letras e caracteres especiais";
    }


    if(empty(trim($_POST["password"]))){
        $password_err = "Digite a senha";     
    } elseif(strlen(trim($_POST["password"])) < 8){
        $password_err = "A senha deve ter 8 caracteres ou mais";
    } else{
        $password = trim($_POST["password"]);
    }



if(empty($username_err) && empty($password_err)){
 echo "<p>aaaaa</p>";
            $param_username = $username;
          //  $param_password = password_hash($password, PASSWORD_DEFAULT); 
            $param_password = $password;
            $param_nome = trim($_POST["nome"]);
            $param_email = trim($_POST["email"]);
            $param_data_de_nascimento = trim($_POST["data"]);
            $param_cpf = trim($_POST["cpf"]);


try {



$statement = $pdo->prepare('INSERT INTO users (nome, email, username, password,data_de_nascimento, cpf ) VALUES (:nome, :email, :username, :password, :data_de_nascimento, :cpf)');

$statement->execute([
    'nome' => $param_nome,
    'email' => $param_email,
    'username' => $param_username,
    'password' => $param_password,
    'data_de_nascimento' => $param_data_de_nascimento,
    'cpf' => $param_cpf,
]);

}
catch(Exception $e){

echo "<p> errooo </p>";
echo $e;

}


header("Location: login.php");

}
}

/*require_once "config.php";
 
$username = $password = $nome = $email = $data = $cpf = "";
$username_err = $password_err = "";

 
if($_SERVER["REQUEST_METHOD"] == "POST"){
 
    if(empty(trim($_POST["username"]))){
        $username_err = "Digite o usuário";
    } elseif(!preg_match('/^[a-zA-Z0-9_]+$/', trim($_POST["username"]))){
        $username_err = "O usuário só pode conter número, letras e caracteres especiais";
    } else{
        $sql = "SELECT id FROM users WHERE username = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            
            $param_username = trim($_POST["username"]);
            
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1){
                    $username_err = "O usuário já está sendo usado";
                } else{
                    $username = trim($_POST["username"]);
                }
            } else{
                echo "Erro";
            }

            mysqli_stmt_close($stmt);
        }
    }

    if(empty(trim($_POST["password"]))){
        $password_err = "Digite a senha";     
    } elseif(strlen(trim($_POST["password"])) < 8){
        $password_err = "A senha deve ter 8 caracteres ou mais";
    } else{
        $password = trim($_POST["password"]);
    }
    
    
    if(empty($username_err) && empty($password_err)){
        
        $sql = "INSERT INTO users (nome, email, username, password,data_de_nascimento, cpf ) VALUES (?, ?, ?, ?, ?, ?)";
         
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "ssssss", $param_nome, $param_email,$param_username,$param_password, $param_data_de_nascimento, $param_cpf );
            
            $param_username = $username;
          //  $param_password = password_hash($password, PASSWORD_DEFAULT); 
            $param_password = $password;
            $param_nome = trim($_POST["nome"]);
            $param_email = trim($_POST["email"]);
            $param_data_de_nascimento = trim($_POST["data"]);
            $param_cpf = trim($_POST["cpf"]);
            
            if(mysqli_stmt_execute($stmt)){
                header("location: login.php");
            } else{
                echo "Erro";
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
    <title>📋 Cadastro</title>
    <meta charset="utf-8"/>
	<link rel="shortcut icon" href="icon.png" type="image/x-icon">
    <link rel="stylesheet" href="cadatro.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <form id = "panel" class = "window" method="post">
		<div class ="title-bar">
            <h2 >Cadastro</h2>
		</div>
        <br>
        <label>Nome Completo:</label>
        <br>
        <input type="text" name="nome" placeholder="Insira Seu Nome">
        <br><br>
        <label>E-Mail</label>
        <br>
        <input type="text" name="email" placeholder="exemplo@email.com">
        <br><br>
        <label>Nick Name:</label>
        <br>
        <input type="text" name="username" placeholder="Nome que aparecerá no placar"  class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $username; ?>">
        <br><br>
        <label>Senha:</label>
        <br>
        <input type="password" name="password" placeholder="8 Caracteres" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $password; ?>">
        <br><br>
        <label>Data de Nascimento</label>
        <br>
        <input type="date" name="data">
        <br><br>
        <label>CPF:</label>
        <br>
        <input type="text" name="cpf" placeholder="000.000.000-00">
        <br><br><br>
        <!--Será mudado para botão quando implementado javascript-->
        <input type="submit" id="botaolink" value="Login" name="acao">
        <a href="login.html" style="float: right;">Retornar ao Login</a>
    </form>
</body>

</html>
