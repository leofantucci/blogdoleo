<?php
                include("conexao.php");
                // Executa a query
                $sql = "SELECT * FROM blogdoleo.categorias";
                $query = mysqli_query($conexao, $sql);
                $categorias = [];
                    // Verifica se a conexão está ativa
                if(!$conexao){
                    die("Erro na conexão com o banco de dados!");
                }
            
                // Percorre os resultados
                while($resultado = mysqli_fetch_assoc($query)){
                    echo "<label>";
                    echo "<input type='checkbox' class='categoria' name='categorias_id' value='" . $resultado['id'] . "'>";
                    echo "<u>" . $resultado['nome'] . "</u>" . $resultado['emoji'];
                    echo "</label><br>";
                }
            
            ?>