<?php
require "Conexao.php";

class Usuario
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Conexao::getInstance();
    }

    public function cadastrar($nome, $email, $senha)
    {
        $sql = $this->pdo->prepare("SELECT id_usuario FROM usuarios WHERE email = :e");
        $sql->bindValue(":e", $email);
        $sql->execute();

        if ($sql->rowCount() > 0) {
            return false; // já existe
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $sql = $this->pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (:n, :e, :s)");
            $sql->bindValue(":n", $nome);
            $sql->bindValue(":e", $email);
            $sql->bindValue(":s", $senhaHash);
            $sql->execute();
            return true;
        }
    }

    public function logar($email, $senha)
    {
        $sql = $this->pdo->prepare("SELECT id_usuario, senha FROM usuarios WHERE email = '$email'");
        $sql->execute();
        $dados = $sql->fetch(PDO::FETCH_ASSOC);
        
        if ($dados) {
            if (password_verify($senha, $dados['senha'])) {
                session_start();
                $_SESSION['id_usuario'] = $dados['id_usuario'];
                return true;
            }
        }
        return false;
    }
}
?>