<?php
class UserRepository {
    public function createUser(string $email): void {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { //FILTER_VALIDATE_EMAIL valida o formato do email
            throw new Exception("Email inválido: $email", 1001); //Exception(mensagem, código)
        }
        // Código para criar o usuário no banco de dados (simulado aqui)
        echo "Usuário com email $email criado com sucesso.\n";
    }
}

$userRepository = new UserRepository();
try {
    $userRepository->createUser("email_invalido"); //Tentativa de criar um usuário com email inválido
} catch (Exception $e) {
    echo "Mensagem: ".$e->getMessage()."<br>"; //Captura e exibe a mensagem de erro
    echo "Código: ".$e->getCode();    //Captura e exibe o código do erro
}