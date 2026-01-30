<?php
class Pessoa {
    public $nome;

    public function __invoke($mensagem) { // Método chamado quando o objeto é chamado como uma função
        echo $mensagem;
    }
}

$pessoa = new Pessoa();
$pessoa("Olá, mundo!"); // Chama automaticamente o método __invoke()