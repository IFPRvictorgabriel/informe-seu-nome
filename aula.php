<?php

$nome = readline("Informe seu nome: ");

$nomeSemEspaco = str_replace(" ", "", $nome);

print("O nome possui " . mb_strlen($nome) . " caracteres\n\n");

print("Maiúsculo: " . strtoupper($nome) . "\n\n");

print("Minúsculo: " . strtolower($nome) . "\n\n");

$NomeExplodido = explode(" ", $nome);

print_r($NomeExplodido);

print(str_replace("a", "@", mb_strtolower($nome)));