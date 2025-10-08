<?php

    include "conexao.php";

    $codigo = $_REQUEST["cod"];
    $descricao = $_REQUEST["descricao"];
    $peso = $_REQUEST["peso"];
    $unidade = $_REQUEST["unidade"];
    $total = $_REQUEST["total"];

    // Atualizar produto
    $sql = "UPDATE produto SET descricao = :descricao, peso = :peso, unidade = :unidade, total = :total WHERE codigo = :codigo";

    $result = $conexao->prepare($sql);
    $result->bindValue(":codigo", $codigo);
    $result->bindValue(":descricao", $descricao);
    $result->bindValue(":peso", $peso);
    $result->bindValue(":unidade", $unidade);
    $result->bindValue(":total", $total);
    $result->execute();

    // Registrar histórico de alteração
    $acao = 'Alteração';
    $produto_nome = $descricao;

    $sql_historico = "INSERT INTO historico_estoque (acao, produto, data_hora) VALUES (:acao, :produto, NOW())";
    $stmt = $conexao->prepare($sql_historico);
    $stmt->bindValue(":acao", $acao);
    $stmt->bindValue(":produto", $produto_nome);
    $stmt->execute();

    header("location: alterar.php?status=2");

?>
