<?php
include 'db.php';

// Executa o comando para apagar todos os registros da tabela
$conn->query("DELETE FROM vendas");

header("Location: historicovendas.php");
exit;
