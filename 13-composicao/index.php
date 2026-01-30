<?php
/* Na composição, uma classe cria a instância de outra classe dentro de si própria, 
sendo assim, quando ela for destruida, a outra classe também será */
class Motor {
    public function ligar() {
        echo "Motor ligado!";
    }
}

class Carro {
    private Motor $motor;

    public function __construct() {
        $this->motor = new Motor(); // A composição ocorre aqui
    }

    public function ligarCarro() {
        $this->motor->ligar(); // Usando o motor dentro do carro
    }
}

$meuCarro = new Carro();
$meuCarro->ligarCarro(); // Vai exibir "Motor ligado!"
