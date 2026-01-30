<?php
class Pessoa
{
    /*public indica que o atributo pode ser acessado de qualquer lugar do código, 
    private indica que o atributo só pode ser acessado dentro da própria classe.*/
    public $nome; 
    public $idade;

    public function saudacao()
    {
        echo "Olá, meu nome é " . $this->nome . " e eu tenho " . $this->idade . " anos.";
    }
}


$pessoa = new Pessoa();
$pessoa->nome = "Guilherme";
$pessoa->idade = 25;
$pessoa->saudacao();