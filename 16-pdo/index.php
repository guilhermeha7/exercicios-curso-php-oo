<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Todos os produtos</h1>
    <?php
    require_once __DIR__ . '/vendor/autoload.php'; //O autoload do Composer vai carregar os arquivos das classes automaticamente quando elas forem usadas, retirando a necessidade de usar require_once manualmente para cada arquivo de classe.

    use App\DAOs\ProdutoDAO;

    $produtoDao = new ProdutoDAO();
    $produtos = $produtoDao->read();

    foreach ($produtos as $produto) {
        echo "ID: " . $produto['id'] . "<br>";
        echo "Nome: " . $produto['nome'] . "<br>";
        echo "Descrição: " . $produto['descricao'] . "<br><hr>";
    }
    ?>

    <h1>Criar Produto</h1>
    <form action="processa.php" method="POST"> <!-- Envia os dados do formulário para processa.php via método POST -->
        <input type="text" name="nome" placeholder="Nome" required><br><br>
        <input type="text" name="descricao" placeholder="Descrição" required><br><br>
        <button type="submit" name="criarProduto">Criar</button><br><br>
    </form>

    <h1>Atualizar Produto</h1>
    <form action="processa.php" method="POST"> <!-- Envia os dados do formulário para processa.php via método POST -->
        <input type="number" name="id" placeholder="Id" required><br><br>
        <input type="text" name="nome" placeholder="Nome" required><br><br>
        <input type="text" name="descricao" placeholder="Descrição" required><br><br>
        <button type="submit" name="atualizarProduto">Atualizar</button>
    </form>

    <h1>Deletar Produto</h1>
    <form action="processa.php" method="POST"> <!-- Envia os dados do formulário para processa.php via método POST -->
        <input type="number" name="id" placeholder="Id" required><br><br>
        <button type="submit" name="deletarProduto">Deletar</button>
    </form>
</body>

</html>