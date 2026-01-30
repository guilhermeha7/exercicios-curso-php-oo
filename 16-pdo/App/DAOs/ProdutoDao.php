<?php

namespace App\DAOs;

use App\Model\Produto; //use indica a localização de uma classe que será usada no arquivo atual
use App\Conexao;

class ProdutoDao
{
    public function create(Produto $p): void
    {
        //Faz a conexão com o banco de dados e começa a escrever a consulta SQL para inserir um novo produto
        $stmt = Conexao::getConn()->prepare("INSERT INTO produtos (nome, descricao) VALUES (:nome, :descricao)");

        //Completa a consulta SQL com os valores do objeto Produto passado como parâmetro
        $stmt->bindValue(":nome", $p->getNome());
        $stmt->bindValue(":descricao", $p->getDescricao());

        //Executa a consulta SQL no banco de dados
        $stmt->execute();
    }

    public function read(): array {
        $stmt = Conexao::getConn()->prepare("SELECT * FROM produtos");
        $stmt->execute();

        if ($stmt->rowCount() > 0) { //Se houver resultados
            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC); //fetchAll busca todas as linhas retornadas por uma consulta SQL e as armazena em um array ($resultado).
            return $resultado;
        }
        else {
            return [];
        }
    }

    public function update(Produto $p): void { //Produto $p aqui representa o objeto produto atualizado
        $stmt = Conexao::getConn()->prepare("UPDATE produtos SET nome = :nome, descricao = :descricao WHERE id = :id");
        
        $stmt->bindValue(":nome", $p->getNome());
        $stmt->bindValue(":descricao", $p->getDescricao());
        $stmt->bindValue(":id", $p->getId());

        $stmt->execute();

    }

    public function delete(int $id): void {
        $stmt = Conexao::getConn()->prepare("DELETE FROM produtos WHERE id = :id");
        
        $stmt->bindValue(":id", $id);

        $stmt->execute();
    }

}
