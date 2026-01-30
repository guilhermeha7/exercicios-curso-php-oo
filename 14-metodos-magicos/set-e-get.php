<?php
class Pessoa {
    private $nome;

    public function __construct() {
        
    }

    public function __get($nome) { // Retorna o valor de uma propriedade privada
        return $this->nome;
    }

    public function __set($nome, $valor) { // Define o valor de uma propriedade privada
        $this->nome = $valor;
    }
}

$pessoa = new Pessoa();
$pessoa->nome = "Joao"; // Chama automaticamente o método __set()

echo $pessoa->nome; // Chama automaticamente o método __get()