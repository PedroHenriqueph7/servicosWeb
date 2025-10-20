<?php

    // Consumo de API - Utilização de um serviço web

    //Requisição através de uma URL (protocolo HTTP)
    $url = "http://localhost/servicos_web/api.php";

    //Guardar um valor de resposta da API
    $resposta = file_get_contents($url);

    // Conversão JSON para um Array associativo
    $arquivoConvertido = json_decode($resposta, true);