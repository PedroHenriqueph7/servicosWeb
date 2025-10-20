<?php


    $ids = [ 25, 1 , 4 , 7];
    foreach ($ids as $id) {
        
        $url = "https://pokeapi.co/api/v2/pokemon/$id";


        $arquivo = file_get_contents( $url);


        $dadosArquivo = json_decode( $arquivo, true );

        $pokemon = $dadosArquivo["name"];
        $tipo = $dadosArquivo["types"][0]["type"]["name"];
        $imagem = $dadosArquivo["sprites"]["other"]["dream_world"]["front_default"];


        echo "<p>Nome: $pokemon</p>";
        echo "<p>Tipo: $tipo</p>";
        echo "<p><img src='$imagem' alt=''></p>";
    } 
       

    

    