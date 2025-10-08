<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produto = $_POST['produto'];
    $quantidade = (int) $_POST['quantidade'];

    $precos = [
        "Prato feito p" => 10.00,
        "Prato feito m" => 12.00,
        "Prato feito g" => 14.00,
        "Marmita p" => 9.00,
        "Marmita m" => 11.00,
        "Marmita g" => 13.00,
        "Por kilo" => 25.00 // preço por quilo
    ];

    $preco_unitario = $precos[$produto] ?? 0;
    $total = $preco_unitario * $quantidade;

    if ($produto && $quantidade > 0) {
        $stmt = $conn->prepare("INSERT INTO vendas (produto, quantidade, preco_unitario, total) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sidd", $produto, $quantidade, $preco_unitario, $total);
        $stmt->execute();
        $stmt->close();
    }
}

header('Location: caixa.php');
exit;
?>
