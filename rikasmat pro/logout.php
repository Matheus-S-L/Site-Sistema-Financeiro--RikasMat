<?php
 // sair da conta 
// Importa as funções do config.php
require __DIR__ . '/config.php';

// Só aceita envio por POST - usado para enviar dados do navegador
exigirPost();

// Apaga todos os dados guardados na sessão
$_SESSION = [];

// Encerra a sessão no servidor
session_destroy();

// mensagem que voçê saiu da conta
responder(true, 'Você saiu da conta.');
