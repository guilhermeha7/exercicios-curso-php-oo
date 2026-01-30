<?php
class Produto {
    public string $nome;
    public float $preco;

    public function __construct(string $nome, float $preco) {
        $this->nome = $nome;
        $this->preco = $preco;
    }
}

class Carrinho {
    public array $produtos = [];

    public function addProduto(Produto $produto): void {
        $this->produtos[] = $produto;
    }

    public function exibirProdutos(): void {
        foreach ($this->produtos as $produto) {
            echo "Produto: {$produto->nome}, Preço: R$ {$produto->preco}<br>";
        }
    }
}

$produto1 = new Produto("Notebook", 2500.00);
$produto2 = new Produto("Mouse", 100.00);

$carrinho = new Carrinho();
$carrinho->addProduto($produto1);
$carrinho->addProduto($produto2);
$carrinho->exibirProdutos();
?>