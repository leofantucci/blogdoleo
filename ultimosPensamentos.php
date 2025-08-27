<?php
    include("conexao.php");
    $sql = "SELECT * FROM blogdoleo.publicacoes";
    $query = mysqli_query($conexao, $sql);
    $publicacoes = [];
    $i = 0;
    while($resultado = mysqli_fetch_assoc($query)){
        $dataHora = new DateTime($resultado['data_publicacao']);
        $data_formatada = $dataHora->format('d/m/Y H:i');
        $publicacoes[$i] = [
            //$nome => $resultado['usuario'], //Linkar com dB de usuários
            'titulo' => $resultado['titulo'],
            'conteudo' => $resultado['conteudo'],
            'id' => $resultado['id'],
            'foto' => $resultado['caminho'],
            'dataFormatada' => $resultado['data_publicacao']
        ];
        $i++;
    }
?>

<?php foreach ($publicacoes as $publicacao): ?>
    <div class= "ultimaPublicacao">
        <h3 class='titulo'><?=$publicacao['titulo']?></h3>
        <h3 class='data'><?=$publicacao['dataFormatada']?></h3>
        <h3 class='conteudo'><?=$publicacao['conteudo']?></h3>
        <img class='foto' src="<?=$publicacao['foto']?>" alt="Foto da Publicação">
    </div>
<?php endforeach; ?>

