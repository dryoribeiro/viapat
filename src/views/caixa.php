<?php
$tituloPagina = "Caixa";
include(__DIR__ . "/../layout/header.php");
?>
<h1>Registrar Venda</h1>

<form action="adicionar_carrinho.php" method="POST">
  <label for="produto">Produto:</label>
  <select name="produto" id="produto" required>
    <option value="Prato feito p">Prato feito p</option>
    <option value="Prato feito m">Prato feito m</option>
    <option value="Prato feito g">Prato feito g</option>
    <option value="Marmita p">Marmita p</option>
    <option value="Marmita m">Marmita m</option>
    <option value="Marmita g">Marmita g</option>
    <option value="Por kilo">Por kilo</option>
  </select>



  <label for="quantidade">Quantidade:</label>
  <input type="number" name="quantidade" id="quantidade" min="1" required>
  <br>
  <button type="submit">Adicionar ao carrinho</button>
</form>
<?php if (!empty($_SESSION['carrinho'])): ?>
  <h3>Carrinho</h3>
  <table>
    <tr>
      <th>Produto</th>
      <th>Quantidade</th>
      <th>Preço Unitário</th>
      <th>Total</th>
      <th>Ação</th>
    </tr>
    <?php
    $total_geral = 0;
    foreach ($_SESSION['carrinho'] as $index => $item):
      $total_geral += $item['total'];
      ?>
      <tr>
        <td><?= htmlspecialchars($item['produto']) ?></td>
        <td><?= $item['quantidade'] ?></td>
        <td>R$ <?= number_format($item['preco_unitario'], 2, ',', '.') ?></td>
        <td>R$ <?= number_format($item['total'], 2, ',', '.') ?></td>
        <td>
          <form action="caixa.php" method="POST" style="margin: 0;">
            <input type="hidden" name="index" value="<?= $index ?>">
            <button type="submit" class="btn btn-danger btn-sm">Remover</button>
          </form>
        </td>

      </tr>
    <?php endforeach; ?>
    <tr>
      <td colspan="3"><strong>Total Geral</strong></td>
      <td><strong>R$ <?= number_format($total_geral, 2, ',', '.') ?></strong></td>
      <td></td>
    </tr>
  </table>

<?php endif; ?>
<form action="caixa.php" method="POST">
  <input type="hidden" name="finalizar_venda" value="1">
  <button type="submit" class="btn btn-success" style="width: 100%;">Finalizar Venda</button>
</form>

<?php if (!empty($mensagem_sucesso)): ?>
  <div class="alert alert-success text-center" style="margin-top: 20px;">
    <?= htmlspecialchars($mensagem_sucesso) ?>
  </div>
<?php endif; ?>

<?php include(__DIR__ . "/../layout/footer.php"); ?>