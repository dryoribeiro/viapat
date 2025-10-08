-- Tabela de Usuários
CREATE TABLE IF NOT EXISTS usuarios (
  id_usuario INTEGER PRIMARY KEY AUTOINCREMENT,
  nome TEXT NOT NULL,
  email TEXT NOT NULL,
  senha TEXT NOT NULL
);

-- Tabela de Produtos
CREATE TABLE IF NOT EXISTS produto (
  codigo INTEGER PRIMARY KEY AUTOINCREMENT,
  descricao TEXT NOT NULL,
  peso DECIMAL(10,2) NOT NULL,
  unidade TEXT NOT NULL,
  total DECIMAL(10,2) NOT NULL
);

-- Tabela de Vendas
CREATE TABLE IF NOT EXISTS vendas (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  data_venda DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  produto TEXT NOT NULL,
  quantidade DECIMAL(10,2) NOT NULL,
  preco_unitario DECIMAL(10,2),
  total DECIMAL(10,2)
);

CREATE INDEX IF NOT EXISTS idx_vendas_produto ON vendas (produto);
CREATE INDEX IF NOT EXISTS idx_produto_descricao ON produto (descricao);

