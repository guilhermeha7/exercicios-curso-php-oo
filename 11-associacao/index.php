<?php
class Pedido {
    public int $id;
    public Cliente $cliente;
}

class Cliente {
    public string $nome;
}

$cliente = new Cliente();
$cliente->nome = "João Silva";
$pedido = new Pedido();
$pedido->id = 1;
$pedido->cliente = $cliente;

$dados = array(
    'id' => $pedido->id,
    'cliente' => $pedido->cliente->nome
);

echo "Id: {$dados['id']}, Cliente: {$dados['cliente']}\n";