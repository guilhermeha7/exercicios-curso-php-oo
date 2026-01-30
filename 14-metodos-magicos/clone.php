<?php
/*clone*/
class Pessoa {
    public $nome;
    
    public function __construct($nome) {
        $this->nome = $nome;
    }

    public function __clone() {
        // Método chamado quando o objeto é clonado
        $this->nome = $this->nome . " (clonado)";
    }
}

$pessoa1 = new Pessoa("Guilherme");
$pessoa2 = clone $pessoa1; // clone cria um novo objeto na memória que recebe os mesmos valores de outro objeto definido, mas com o método __clone() aplicado

echo $pessoa1->nome."<br>";
echo $pessoa2->nome;
