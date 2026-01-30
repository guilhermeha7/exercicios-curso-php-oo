<?php
class ContaBancaria {
    private $saldo;

    public function __construct() { //Quando a classe for instanciada, o saldo começa em 0
        $this->saldo = 0;
    }

    public function getSaldo() {
        return $this->saldo;
    }

    public function depositar($valor) {
        if ($valor > 0) {
            $this->saldo += $valor;
        } else {
            echo "Valor de depósito inválido.";
        }
    }

    public function sacar($valor) {
        if ($valor > 0 && $valor <= $this->saldo) {
            $this->saldo -= $valor;
        } else {
            echo "Saldo insuficiente ou valor de saque inválido.";
        }
    }
}