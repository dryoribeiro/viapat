<?php
class Conexao
{
    private static $pdo;

    // Função para retornar a conexão (cria apenas uma vez)
    public static function getInstance()
    {
        if (!self::$pdo) {
            try {
                self::$pdo = new PDO("sqlite:" . __DIR__ . "/viapat.db");
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$pdo->exec('PRAGMA foreign_keys = ON;');
            } catch (PDOException $e) {
                die("Erro ao conectar: " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}
?>
