<?php


    $cartas = [ "Exodia%20the%20Forbidden%20One", "Right%20Arm%20of%20the%20Forbidden%20One", "Left%20Arm%20of%20the%20Forbidden%20One", "Right%20Leg%20of%20the%20Forbidden%20One", "Left%20Leg%20of%20the%20Forbidden%20One"];

    foreach ($cartas as $cart) {
        $url = "https://db.ygoprodeck.com/api/v7/cardinfo.php?name=$cart";


            $arquivo = file_get_contents($url);

            $arrayArquivo = json_decode($arquivo, true);
            
            $card = $arrayArquivo["data"][0];
            
            $nome = $card["name"];
            $descricao = $card["desc"];
            $imagem = $card["card_images"][0]["image_url"];


            echo "<p>Nome: $nome </p>";

            echo "<p> <img src='$imagem' alt=''> </p>";
            echo "<p>Descrição $descricao</p>";
            
    }
    



