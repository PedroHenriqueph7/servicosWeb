<?php

$cep = 03639000;
$url = "https://brasilapi.com.br/api/cep/v1/{cep}";

$arquivo = file_get_contents($url);

$dadosArquivo = json_decode($arquivo, true);

$cep = $dadosArquivo["cep"];
$state = $dadosArquivo["state"];
$city = $dadosArquivo["city"];
$neighborhood = $dadosArquivo["neighborhood"];
$street = $dadosArquivo["street"];
$service = $dadosArquivo["service"];


echo "<p> Cep:  </p>";