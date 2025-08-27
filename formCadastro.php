<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado Cadastro</title>
    <meta http-equiv="refresh" content="0;url=index.php">
</head>
<body>
<?php
    include("conexao.php");
    $nome = $_POST["nome"];
    $login = $_POST["login"];
    $email = $_POST["email"];
    $senha = $_POST["senha"];
    $sql = "INSERT INTO usuarios(nome, usuario, email, senha) VALUES ('$nome', '$login', '$email', '$senha')";
    if(mysqli_query($conexao, $sql)){
        echo "Usuário cadastrado com sucesso";
    }
?>


</body>
</html>