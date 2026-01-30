<?php
require_once './Models/Veiculo.php';
require_once './Models/Carro.php';
require_once './Models/Moto.php';

$carro = new Carro();
$carro->modelo = "Sedan";
$carro->cor = "Preto";

echo "Carro: " . $carro->modelo . " - " . $carro->cor . "\n";
echo $carro->ligar() . "\n";