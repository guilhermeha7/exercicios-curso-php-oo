<?php
class Pessoa {
    public string $nome;

    /*Um abtributo de classe/estático não é um dado de um objeto específico, 
    mas sim do próprio coletivo da classe.*/
    public static int $contador = 0; 

    public function __construct(string $nome) {
        $this->nome = $nome;
        //Incrementa o contador sempre que um novo objeto for criado
        self::$contador++; //self é usado para acessar um membro estático dentro da classe
    }

    public static function getTotalDePessoas(): int { //Sempre quando uma função não depende de dados de um objeto específico, ela pode ser estática
        return self::$contador;
    }
}

$p1 = new Pessoa("Guilherme");
$p2 = new Pessoa("Melissa");
$p3 = new Pessoa("Ross");

echo "Total de pessoas: " . Pessoa::getTotalDePessoas(); //Acessando o método estático usando o nome da classe