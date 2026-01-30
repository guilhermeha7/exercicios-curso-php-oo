<?php
abstract class Figura { //Não podemos criar um objeto a partir da classe Figura
    public string $cor;

    abstract public function calcularArea(); //Obriga a usar implementações próprias em todas as classes filhas
}

class Quadrado extends Figura {
    public $lado;

    public function __construct($lado, $cor) {
        $this->lado = $lado;
        $this->cor = $cor;
    }

    public function calcularArea() {
        return $this->lado * $this->lado;
    }
}

class Circulo extends Figura {
    public $raio;

    public function __construct($raio, $cor) {
        $this->raio = $raio;
        $this->cor = $cor;
    }

    public function calcularArea() {
        return pi() * ($this->raio ** 2);
    }
}

$quadrado = new Quadrado(4, 'vermelho');
echo "Área do quadrado: " . $quadrado->calcularArea() . ", Cor: " . $quadrado->cor . "\n";

$circulo = new Circulo(3, 'azul');
echo "<br> Área do círculo: " . $circulo->calcularArea() . ", Cor: " . $circulo->cor . "\n";