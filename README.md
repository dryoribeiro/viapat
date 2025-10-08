# Projeto ViaPat

Este é um projeto PHP que utiliza **SQLite** como banco de dados.  
O sistema inclui telas de login, cadastro, registro de vendas e gerenciamento de estoque.

## Pré-requisitos

- PHP 7.4 ou superior
- Extensão PDO SQLite habilitada

## Estrutura do projeto

├─ database/ # Banco de dados SQLite e classes
├─ public/ # Imagens, CSS, JS
├─ src/
│ └─ views/ # Páginas do sistema (login, cadastro, etc.)
│ └─ layout/ # Layout do sistema
├─ index.php # Gerenciador de rotas
├─ .htaccess # Substituição de rotas
└─ README.md


## Executando o projeto

Para rodar o projeto localmente, abra o terminal na raiz do projeto e execute:

```bash
php -S localhost:8000 -t ./
```

## Acessando o projeto

http://localhost:8000/