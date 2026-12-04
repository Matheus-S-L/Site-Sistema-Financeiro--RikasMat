<?php
 // login 

// Importa as funções do config.php
require __DIR__ . '/config.php';

// Só aceita envio por POST - usado para enviar dados do navegador
exigirPost();

//  Recebe o e-mail e a senha -
$email = strtolower(campo('email'));
// Confere se a senha foi enviada
$senha = isset($_POST['senha']) && is_string($_POST['senha']) ? $_POST['senha'] : '';

//Carrega os usuários cadastrados 
$usuarios = lerUsuarios();

// Confere os dados

if (!isset($usuarios[$email]) || !password_verify($senha, $usuarios[$email]['senha'])) {
    responder(false, 'E-mail ou senha incorretos.', ['campo' => 'senha']);
}


logar($usuarios[$email]);
responder(true, 'Login realizado!', ['usuario' => $_SESSION['usuario']]);
