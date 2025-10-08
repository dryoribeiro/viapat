<?php

    include "conexao.php";

    $codigo = $_REQUEST["cod"];

    // Buscar nome do produto antes de excluir
    $sql_busca = "SELECT descricao FROM produto WHERE codigo = :codigo";
    $stmt_busca = $conexao->prepare($sql_busca);
    $stmt_busca->bindValue(":codigo", $codigo);
    $stmt_busca->execute();
    $produto = $stmt_busca->fetch(PDO::FETCH_ASSOC);
    $produto_nome = $produto ? $produto['descricao'] : 'Desconhecido';

    // Excluir produto
    $sql = "DELETE FROM produto WHERE codigo = :codigo";
    $result = $conexao->prepare($sql);
    $result->bindValue(":codigo", $codigo);
    $result->execute();

    // Registrar no histórico
    $acao = 'Exclusão';
    $sql_historico = "INSERT INTO historico_estoque (acao, produto, data_hora) VALUES (:acao, :produto, NOW())";
    $stmt = $conexao->prepare($sql_historico);
    $stmt->bindValue(":acao", $acao);
    $stmt->bindValue(":produto", $produto_nome);
    $stmt->execute();

    header("location: excluir.php?status=1");

?>
