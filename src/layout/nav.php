<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/inicio">VIA PAT</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
      aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <!-- Caixa -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="caixaDropdown" role="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            Caixa
          </a>
          <ul class="dropdown-menu" aria-labelledby="caixaDropdown">
            <li><a class="dropdown-item" href="/caixa">Registro de Vendas</a></li>
            <li><a class="dropdown-item" href="#">Histórico de Vendas</a></li>
          </ul>
        </li>

        <!-- Estoque -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="estoqueDropdown" role="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            Estoque
          </a>
          <ul class="dropdown-menu" aria-labelledby="estoqueDropdown">
            <li><a class="dropdown-item" href="#">Consultar</a></li>
            <li><a class="dropdown-item" href="#">Cadastrar</a></li>
            <li><a class="dropdown-item" href="#">Registro de Modificações</a></li>
          </ul>
        </li>

        <!-- Contatar -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="contatarDropdown" role="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            Contatar
          </a>
          <ul class="dropdown-menu" aria-labelledby="contatarDropdown">
            <li><a class="dropdown-item" href="#">Fornecedores</a></li>
            <li><a class="dropdown-item" href="#">Desenvolvedores</a></li>
          </ul>
        </li>
      </ul>

      <!-- Botão de logout -->
      <div class="d-flex">
        <a href="login" class="btn btn-outline-light btn-sm">Sair</a>
      </div>
    </div>
  </div>
</nav>