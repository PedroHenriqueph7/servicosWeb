<?php

    // Estruturando uma API


    // Cabecalho da API
   header("Content-Type: application/json; charset: UTF-8");
   header("Access-Control-Allow-Origin: *");

    // Sistemas de serviço web

    // Leitura do arquivo JSON e armazenado e transformado em Array
    $pacocas = json_decode(file_get_contents("pacoca.json"), true);

    
    

    function cadastrar_pacoca($nome, $tipo, $origem, $nutrientes) {
       
        $pacocas["paçocas"]["Paçoca de amendoim"]["nome"] = $nome;
        $pacocas["paçocas"]["Paçoca de amendoim"]["tipo"] = $tipo;
        $pacocas["paçocas"]["Paçoca de amendoim"]["origem"] = $origem;
        $pacocas["paçocas"]["Paçoca de amendoim"]["nutrientes"] = $nutrientes;

        if (false){
            salvar_dados($pacocas);
        }
    }
    
    

    //echo  $pacocas["paçocas"]["Paçoca de coco"]["nome"];
    //echo  $pacocas["paçocas"]["Paçoca de amendoim"]["nome"];


    function salvar_dados($variavel) {
         file_put_contents("pacoca.json", json_encode($variavel,JSON_PRETTY_PRINT));
    }
   


   // $alunos = ["nome" => "Ana", "curso" => "Design"];

    // Saida da API

    echo json_encode($pacocas);
?>