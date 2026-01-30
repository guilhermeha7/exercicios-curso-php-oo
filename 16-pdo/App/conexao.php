<?php
namespace App;

use PDO; //use importa uma classe de outro namespace (no caso, o namespace global) para o seu código, permitindo que você a utilize diretamente.

class Conexao {
    private static $instance;

    public static function getConn() { 
        if (!isset(self::$instance)) { //Se não existir uma instância de conexão, cria uma nova conexão
            self::$instance = new PDO('mysql:host=localhost:3306;dbname=pdo', 'root', '1234567'); //Cria uma nova conexão com o banco de dados MySQL
        }
        return self::$instance;
    }
}