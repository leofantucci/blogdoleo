<?php

    if(isset($_POST['email']) && strlen($_POST['email']) > 0 && strlen($_POST['email']) <= 32 || 
    isset($_POST['usuario']) && strlen($_POST['usuario']) > 0 && strlen($_POST['usuario']) <= 15 ||
    isset($_POST['senha']) && strlen($_POST['senha']) > 0 && strlen($_POST['senha']) <= 32 || 
    isset($_POST['nome']) && strlen($_POST['nome']) > 0 && strlen($_POST['nome']) <= 32){
        if(strlen($_POST['nome']) == 0){
            echo "Preencha seu nome";
        }
        if(strlen($_POST['senha']) == 0){
            echo "Preencha sua senha";
        }
        if(strlen($_POST['email']) == 0){
            echo "Preencha seu email";
        }
        if(strlen($_POST['usuario']) == 0){
            echo "Preencha seu usuario";
        }
    }
    ?>
