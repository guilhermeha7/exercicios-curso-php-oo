<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Model\Produto;
use App\DAOs\ProdutoDao;

if (isset($_POST['criarProduto'])) { // Verifica se o formulário de criação de produto foi enviado
    $nome = $_POST['nome']; // Obtém o valor do campo 'nome' do formulário
    $descricao = $_POST['descricao']; // Obtém o valor do campo 'descricao'

    $produto = new Produto($nome, $descricao); // Cria um novo objeto Produto com os dados do formulário
    $produtoDao = new ProdutoDao();
    $produtoDao->create($produto);

    redirectToHome();
}

if (isset($_POST['atualizarProduto'])) {

    $produto = new Produto($_POST['nome'], $_POST['descricao']);
    $produto->setId((int)$_POST['id']);

    $produtoDao = new ProdutoDao();
    $produtoDao->update($produto);

    redirectToHome();
}

if (isset($_POST['deletarProduto'])) {
    $id = (int)$_POST['id'];

    $produtoDao = new ProdutoDao();
    $produtoDao->delete($id);
    redirectToHome();
}

function redirectToHome(): void
{
    header("Location: index.php");
    exit();
}
