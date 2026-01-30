<?php

namespace classes;

class Produto {
    public string $nome;
    public float $preco;

    public function mostrarDetalhes(): void {
        echo "Produto: {$this->nome}, Preço: R$ {$this->preco}\n";
    }   
}