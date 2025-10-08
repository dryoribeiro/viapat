<?php 
  $tituloPagina = "Inicio";
  include(__DIR__ . "/../layout/header.php");
?>

<div class="p-4 p-md-5 mb-4 rounded text-body-emphasis bg-body-secondary">
  <div class="col-lg-12 px-0">
    <h1 class="display-4 fst-italic">Bem-vindo ao Sistema de Gestão Completo do seu Restaurante!</h1>
    <p class="lead my-8">Nosso sistema foi desenvolvido para otimizar a gestão do seu restaurante, centralizando
      todas as informações e processos em um único lugar. </p>
  </div>
</div>
<div class="row">
  <div class="col-md-8">
      <div class="border rounded p-4 shadow-sm">
        <strong class="d-inline-block mb-2 text-primary-emphasis">Caixa</strong>
        <h3 class="mb-0">Registrar caixa</h3> <br>
        <p class="card-text mb-auto">Aqui você pode registrar vendas do caixa do restaurante, e encontra-las no
          historico de vendas com todas as informações e sem esforços!</p>
        <a href="/caixa">
          Ir para o caixa
        </a>
      </div>
  </div>
  <div class="col-md-4">
  <div class="">
    <img src="../../public/images/carrinho.jpg" alt="Carrinho" class="img-fluid rounded">
    </div>
  </div>
</div>
<div class="row mb-2">
  <div class="col-md-8 d-flex align-items-center">
    <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
      <div class="col p-4 d-flex flex-column position-static">
        <strong class="d-inline-block mb-2 text-primary-emphasis">Produtos</strong>
        <h3 class="mb-0">Consulta de produtos</h3> <br>
        <p class="card-text mb-auto">Aqui você pode ver os ingredientes que estão no seu estoque e suas informações
          dos produtos listados como; medidas e suas quantidades</p>
        <a href="consulta.php" class="icon-link gap-1 icon-link-hover stretched-link">
          Ir para a consulta de produtos
          <svg class="bi">
            <use xlink:href="consulta.php" />
          </svg>
        </a>
      </div>
    </div>
  </div>
  <div class="col-md-4 d-flex justify-content-center align-items-center">
    <img src="../../public/images/produtos.jpg" alt="Produtos" class="img-fluid rounded">
  </div>
</div>

<?php include(__DIR__ . "/../layout/footer.php"); ?>