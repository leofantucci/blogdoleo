<?php
    include("conexao.php");

    $sql = "SELECT * FROM blogdoleo.publicacoes ORDER BY id DESC LIMIT 1";
  
    $resultado = $conexao->query($sql);
    
    $titulo = $_POST["titulo"];
    $foto = $_FILES["foto"]; 
    $conteudo = $_POST["conteudo"];
    if(isset($_FILES["foto"])){
        $pasta = "/blogdoleo/uploads/publicacoes/";
        $nomeArquivo = uniqid() . "_" . $_FILES["foto"]["name"];
        $caminho_local = $pasta . $nomeArquivo;
        if(move_uploaded_file($_FILES["foto"]["tmp_name"], $caminho_local)){
            $sql = "INSERT INTO publicacoes(titulo, conteudo, caminho) VALUES ('$titulo', '$conteudo', '$caminho_local')";
            if(mysqli_query($conexao, $sql)){
                echo "Publicação cadastrada com sucesso!";
            } else{
                echo "Erro ao cadastrar publicação: " . mysqli_error($conexao);
            }
        } else{
            echo "Erro ao fazer upload de imagem";
        }
    }
    print_r($resultado);
    var_dump($resultado);

?>