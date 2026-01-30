<?php
class Veiculo { //O padrão de nomenclatura para classes em PHP é PascalCase, ou seja, a primeira letra de cada palavra em maiúsculo.
    public $modelo;
    public $cor;

    public function ligar() {
        return "O veículo está ligado.";
    }
}