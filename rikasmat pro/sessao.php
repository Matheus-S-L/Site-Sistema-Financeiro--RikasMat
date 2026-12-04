<?php


// Importa o config.php, que também inicia a sessão
require __DIR__ . '/config.php';

// Se existe um usuário guardado na sessão, envia os dados dele para o site
if (isset($_SESSION['usuario'])) {
    responder(true, '', ['usuario' => $_SESSION['usuario']]);
}

// 
responder(false);
