<?php
    $hostname = "localhost";
    $bancodedados = "blogdoleo";
    $user = "root";
    $senha = "";
 
    $conexao = new mysqli($hostname, $user, $senha, $bancodedados);
    if($conexao->connect_errno){
        echo "Falha ao conectar: (" . $conexao->connect_errno . ")";
    } else{
        //echo "Conectado ao banco de dados";
    }
?>