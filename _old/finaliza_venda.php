<?php
session_start();
include 'db.php'; 

if (!empty($_SESSION['carrinho'])) {
    $conexao = new mysqli("localhost", "usuario", "senha", "banco"); // Ajuste para sua conexão
    
    if ($conexao->connect_error) {
        die("Conexão falhou: " . $conexao->connect_error);
    }

    foreach ($_SESSION['carrinho'] as $item) {
        $produto = $conexao->real_escape_string($item['produto']);
        $quantidade = $item['quantidade'];
        $preco_unitario = $item['preco_unitario'];
        $total = $item['total'];
        $data_venda = date('Y-m-d H:i:s');

        $query = "INSERT INTO historico_vendas (produto, quantidade, preco_unitario, total, data_venda) 
                  VALUES ('$produto', $quantidade, $preco_unitario, $total, '$data_venda')";
        
        if (!$conexao->query($query)) {
            echo "Erro ao registrar a venda: " . $conexao->error;
        }
    }

    unset($_SESSION['carrinho']);

    header("Location: caixa.php");
    exit;
} else {
    echo "O carrinho está vazio!";
}
?>
