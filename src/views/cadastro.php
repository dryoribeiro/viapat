<?php
require_once __DIR__ . '/../../database/Usuario.php';
$u = new Usuario();

$popup = "";

if (isset($_POST['nome'])) {
  $nome = $_POST['nome'];
  $email = $_POST['email'];
  $senha = $_POST['senha'];
  $senha2 = $_POST['senha2'];

  if (!empty($nome) && !empty($email) && !empty($senha) && !empty($senha2)) {
    if ($senha === $senha2) {
      if ($u->cadastrar($nome, $email, $senha)) {
        $popup = "<div class='alert alert-success' role='alert'>Cadastro realizado com sucesso! Você já pode logar.</div>";
      } else {
        $popup = "<div class='alert alert-danger' role='alert'>E-mail já cadastrado!</div>";
      }
    } else {
      $popup = "<div class='alert alert-warning' role='alert'>As senhas não coincidem!</div>";
    }
  } else {
    $popup = "<div class='alert alert-warning' role='alert'>Preencha todos os campos!</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro - ViaPat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">

  <div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
      <img src="../../public/images/logoviapat.png" class="card-img-top mx-auto d-block mb-3" style="width: 180px;"
        alt="Logo">

      <?php if ($popup != ""): ?>
        <div class="mb-3">
          <?php echo $popup; ?>
        </div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <input type="text" class="form-control" placeholder="Nome" name="nome" required>
        </div>
        <div class="mb-3">
          <input type="email" class="form-control" placeholder="Email" name="email" required>
        </div>
        <div class="mb-3">
          <input type="password" class="form-control" placeholder="Senha" name="senha" required>
        </div>
        <div class="mb-3">
          <input type="password" class="form-control" placeholder="Confirme a Senha" name="senha2" required>
        </div>
        <div class="d-flex justify-content-between">
          <a href="login" class="btn btn-outline-secondary w-50 me-2">Voltar</a>
          <button type="submit" class="btn btn-primary w-50">Cadastrar</button>
        </div>
      </form>
    </div>
  </div>

</body>

</html>