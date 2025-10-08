<?php

// Função para incluir as páginas
function render($page)
{
    $file = __DIR__ . "/src/views/" . $page . ".php";
    if (file_exists($file)) {
        include_once $file;
    } else {
        echo "Página não encontrada!";
    }
}

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($uri) {
    case '/inicio':
        render('inicio');
        break;
    case '/caixa':
        render('caixa');
        break;
    case '/cadastro':
        render('cadastro');
    default:
        render('login');
        break;
}
