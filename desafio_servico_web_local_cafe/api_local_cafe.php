<?php

    $url = "cliente.json";

    $dados = file_get_contents($url);

    $resultado = json_decode($dados, true);

    echo "<h4>Dados do Cliente:</h4>";
    echo "<p>Nome: ". $resultado['nome'] ."</p>";
    echo "<p>Idade: ". $resultado['idade'] ."</p>";
    echo "<p>Profissao: ". $resultado['profissao'] ."</p>";
    echo "<p>Cidade: ". $resultado['cidade'] ."</p>";
  

?>