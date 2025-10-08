<?php
include 'db.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=vendas.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['Data', 'Produto', 'Quantidade', 'Preço Unitário', 'Total']);

$result = $conn->query("SELECT * FROM vendas ORDER BY data_venda DESC");
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['data_venda'],
        $row['produto'],
        $row['quantidade'],
        number_format($row['preco_unitario'], 2, ',', '.'),
        number_format($row['total'], 2, ',', '.')
    ]);
}

fclose($output);
exit;
?>
