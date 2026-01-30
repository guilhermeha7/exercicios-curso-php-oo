<?php
require_once 'classes/produto.php';
require_once 'models/produto.php';

$produto = new \classes\Produto(); //Aqui, \classes\ serve para especificar qual a classe Produto deve ser criada. Alternativamente, poderia ser usado um alias com a palavra-chave "use", por exemplo: use classes\Produto;
$produto->nome = "Notebook";
$produto->preco = 2500.00;
$produto->mostrarDetalhes();