<?php
session_start();

$produto = $_POST['produto'];
$quantidade = intval($_POST['quantidade']);

// Preços simulados
$tabela_precos = [
    "Prato feito p" => 12.00,
    "Prato feito m" => 15.00,
    "Prato feito g" => 18.00,
    "Marmita p" => 10.00,
    "Marmita m" => 13.00,
    "Marmita g" => 16.00,
    "Por kilo" => 30.00 // Ex: R$30 o quilo
];

$preco_unitario = $tabela_precos[$produto];
$total = $quantidade * $preco_unitario;

$_SESSION['carrinho'][] = [
    'produto' => $produto,
    'quantidade' => $quantidade,
    'preco_unitario' => $preco_unitario,
    'total' => $total
];

header("Location: caixa.php");
exit;
