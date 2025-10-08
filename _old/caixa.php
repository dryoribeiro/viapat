<?php
session_start();
include 'db.php'; // <-- isso garante que $pdo está disponível

if (!isset($_SESSION['carrinho'])) {
  $_SESSION['carrinho'] = [];
}

// REMOVER ITEM
if ($_SERVER['REQUEST_METHOD'] == 'POST' && array_key_exists('index', $_POST)) {
  $index = $_POST['index'];
  if (isset($_SESSION['carrinho'][$index])) {
    unset($_SESSION['carrinho'][$index]);
    $_SESSION['carrinho'] = array_values($_SESSION['carrinho']);
  }
}

// FINALIZAR VENDA
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['finalizar_venda'])) {
  if (!empty($_SESSION['carrinho'])) {
    $data_venda = date('Y-m-d H:i:s');
    $total_geral = 0;

    foreach ($_SESSION['carrinho'] as $item) {
      $produto = $item['produto'];
      $quantidade = $item['quantidade'];
      $preco_unitario = $item['preco_unitario'];
      $total = $item['total'];
      $total_geral += $total;

      $stmt = $conn->prepare("INSERT INTO vendas (produto, quantidade, preco_unitario, total, data_venda) VALUES (?, ?, ?, ?, ?)");
      $stmt->bind_param("sidds", $produto, $quantidade, $preco_unitario, $total, $data_venda);
      $stmt->execute();
    }

    $_SESSION['carrinho'] = [];
    $mensagem_sucesso = "Venda finalizada com sucesso!";
  }
}
?>


<!doctype html>
<html lang="en" data-bs-theme="auto">

<head>
  <script src="../assets/js/color-modes.js"></script>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
  <meta name="generator" content="Hugo 0.122.0">
  <link rel="icon" href="fotos/icon.jpg">
  <title>Tela De Inicio</title>

  <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/blog/">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
    crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">
  <link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Playfair&#43;Display:700,900&amp;display=swap" rel="stylesheet">
  <link href="blog.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f4f9;
      color: #333;
      margin: 0;
      padding: 20px;
    }

    h1,
    h2 {
      text-align: center;
      color: #2c3e50;
    }

    form {
      background-color: #fff;
      max-width: 500px;
      margin: 20px auto;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
    }

    select,
    input[type="number"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 16px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    button {
      background-color: #3498db;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      width: 100%;
      font-size: 16px;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #2980b9;
    }

    table {
      width: 90%;
      margin: 30px auto;
      border-collapse: collapse;
      background-color: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.08);
    }

    th,
    td {
      padding: 12px 18px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #3498db;
      color: white;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    @media (max-width: 600px) {

      table,
      form {
        width: 95%;
      }
    }
  </style>
</head>

<body>

  <!-- Custom styles for this template -->
  <link href="https://fonts.googleapis.com/css?family=Playfair&#43;Display:700,900&amp;display=swap" rel="stylesheet">
  <!-- Custom styles for this template -->
  <link href="blog.css" rel="stylesheet">
  </head>

  <body>

    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
      <symbol id="aperture" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
        stroke-width="2" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="10" />
        <path
          d="M14.31 8l5.74 9.94M9.69 8h11.48M7.38 12l5.74-9.94M9.69 16L3.95 6.06M14.31 16H2.83m13.79-4l-5.74 9.94" />
      </symbol>
      <symbol id="cart" viewBox="0 0 16 16">
        <path
          d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .49.598l-1 5a.5.5 0 0 1-.465.401l-9.397.472L4.415 11H13a.5.5 0 0 1 0 1H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l.84 4.479 9.144-.459L13.89 4H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
      </symbol>
      <symbol id="chevron-right" viewBox="0 0 16 16">
        <path fill-rule="evenodd"
          d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z" />
      </symbol>
    </svg>

    <!-- Cabeçalho -->
    <header class="border-bottom lh-1 py-3" style="background-color: GOLD; width: 100%;">
      <div class="row flex-nowrap justify-content-between align-items-center mx-0">
        <div class="col-4 text-center">
          <a class="blog-header-logo text-body-emphasis text-decoration-none" href="inicio.php">VIA PAT</a>
        </div>
        <div class="col-4 d-flex justify-content-end align-items-center">
        </div>
        <div class="col-4 text-center">
          <a class="btn btn-sm btn-outline-secondary" href="index.php">Sign up</a>
        </div>
      </div>
    </header>

    <div class="nav-scroller py-2 mb-3 border-bottom px-3" style="background-color: GOLD; ">
      <nav class="nav nav-underline justify-content-between">

        <a class="nav-item nav-link link-body-emphasis" href="inicio.php">Inicio</a>
        <a class="nav-item nav-link link-body-emphasis" href="caixa.php">Caixa de Registro de Vendas</a>
        <a class="nav-item nav-link link-body-emphasis" href="consulta.php">Consultar Estoque</a>
        <a class="nav-item nav-link link-body-emphasis" href="fornecedores.php">Contatar Fornecedores</a>
        <a class="nav-item nav-link link-body-emphasis" href="desenvolvedores.php">Contatar Desenvolvedores</a>
        <div class="btn-group">
          <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            Menu de Opções
          </button>
          <ul class="dropdown-menu">
            <small class="d-block mt-2 mb-1"><strong>Estoque:</strong></small>
            <li><a class="dropdown-item" href="cadastro.php">Cadastrar novo ingrediente</a></li>
            <li><a class="dropdown-item" href="excluir.php">Excluir ingrediente</a></li>
            <li><a class="dropdown-item" href="alterar.php">Alterar ingrediente</a></li>
            <li><a class="dropdown-item" href="historico_estoque.php">Registro de Modificações Estoque</a></li>

            <small class="d-block mt-2 mb-1"><strong>Caixa:</strong></small>
            <li><a class="dropdown-item" href="historicovendas.php">Histórico de Vendas</a></li>

          </ul>
        </div>
      </nav>
    </div>
    </div>


    </div>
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


    </main>

    <footer class="py-5 text-center text-body-secondary bg-body-tertiary" style="width: 100%; margin: 0;">
      <p>Desenvolvedores: Adryani Ribeiro, Ana Flávia Reis</p>
      <p class="mb-0">
        <a href="#">Back to top</a>
      </p>
    </footer>
    <script src="../assets/dist/js/bootstrap.bundle.min.js"></script>

  </body>

</html>