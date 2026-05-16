<?php
incluido('conexao.php');

if(isset($_POST['email']) || isset($_POST["senha"])) {

    if(strlen($_POST['email']) == 0) {
        echo 'Preencha seu e-mail';
    } else if(strlen($_POST['senha']) == 0) {
        echo "Preencha sua senha";
    } else {

        $email = $mysql->real_escape_string($_POST['email']);
        $email = $mysql->real_escape_string($_POST['senha']);

        $sql_code = "SELECT * usuarios WHERE email = '$email' AND senha = '$senha'";
        $sql_query = $mysqli->query($sql_code) or die("falha na execução do código SQL: " . $mysqli->error);

        $quantidade = $sql_query->num_rows;

        if($quantidade == 1) {

            $usuario =$sql_query->fetch_assoc();

            if(isset($_SESSION)) {
                session_start();
            }

            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome'];

            header("location: painel.php");

        } else {
            echo "Falha ao logar! E-mail ou senha incorretos";
        }

    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta https-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <h1>Acesso sua conta</h1>
    <form action="" method="POST">
        <p>
            <label>E-mail</label>
            <input type="text" name="email">
        </p>
        <p>
            <label>Senha</label>
            <input type="password" name="Senha">
        </p>
        <p>
            <button  type="subemit">Enviar</button>
        </p>
    </form>
    
</body>
</html>

