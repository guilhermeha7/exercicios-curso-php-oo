<?php
class Pessoa {
    public string $nome;

    public function __toString(): string // Método chamado quando o objeto é convertido para string
    {
        return "Meu nome é ".$this->nome;
    }
}

$pessoa = new Pessoa();
$pessoa->nome = "Mei Misaki";
echo $pessoa; // Chama automaticamente o método __toString()