<?php
/*Polimorfismo é cada subclasse implementar uma ação diferente para um mesmo método herdado da classe pai.*/
abstract class Animal {
    abstract public function andar(): void;
}

class Cachorro extends Animal {
    public function andar() : void {
        echo "O cachorro está andando. <br>";
    }
}

class Gato extends Animal {
    public function andar() : void {
        echo "O gato está andando. <br>";
    }
}

$cachorro = new Cachorro();
$gato = new Gato();
$cachorro->andar();
$gato->andar();