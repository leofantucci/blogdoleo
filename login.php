<?php
    $erro = [];

    if(!isset($_SESSION)){
            session_start();
    }
    include "conexao.php";
    if(isset($_POST['usuario']) || isset($_POST['senha'])){
        
        $usuario_post = $_POST['usuario'];
        $senha_post = $_POST['senha'];

        $sql = "SELECT usuario, senha, id FROM usuarios WHERE usuario='$_SESSION[usuario]";
        $sql_query = mysqli_query($conexao, $sql);
        $resultado = $sql_query->fetch_assoc();
        $total = $sql_query->num_rows;

        if($total == 0){
            $erro[] = "Erro! Este email não pertence a nenhum usuário";
        } else{
            if($resultado['senha'] == $_SESSION['senha']){
                $_SESSION['usuario'] == $resultado['id'];
            } else{
                $erro[] = "Senha incorreta";
            }
        }
        
        if(count($erro) == 0 || !isset($erro)){
            header("Location: formLogin.php");
            exit;
        }
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog do Leo - Login</title>
</head>
<body>
    <?php if(count($erro) > 0){
        foreach($erro as $msg){
            echo "<p>$msg</p>";
        }
    }
    ?>
    <div class="formulario">
        <form method="POST" class="formLogin">
            <input type="text" name="usuario" placeholder="Insira seu usuário">
            <input type="password" name="senha" placeholder="Insira sua senha">
            <input type="submit" value="Enviar">
        </form>
    </div>
</body>
</html>