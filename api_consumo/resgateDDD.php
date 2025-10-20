<?php

$url = "https://brasilapi.com.br/api/ddd/v1/11";

$resposta = file_get_contents($url);

$dados = json_decode($resposta, true);

$estado = $dados["state"];

$cidades = $dados["cities"];

    echo "<h3> Estado:: $estado </h3>";
    echo "<h4> Cidades de $estado</h4>";
    foreach($cidades as $cidade) {
        echo $cidade ."\n";
    }

?>