<?php

// criar conta

// Importa as funções do config.php
require __DIR__ . '/config.php';

// Só aceita envio por POST - sado para enviar dados do navegador
exigirPost();

//  recebe os dados do formulario 
$nome    = campo('nome');
$email   = strtolower(campo('email')); 
$celular = campo('celular');

$senha   = isset($_POST['senha']) && is_string($_POST['senha']) ? $_POST['senha'] : '';

// Valida os dados 
// Se algo estiver errado, responde com a mensagem e o campo com problema


// strlen conta o tamanho do texto
if (strlen($nome) < 3) responder(false, 'Digite seu nome completo.', ['campo' => 'nome']);


// 
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) responder(false, 'E-mail inválido.', ['campo' => 'email']);

// 
if (strlen(preg_replace('/\D/', '', $celular)) !== 11) responder(false, 'Celular inválido.', ['campo' => 'celular']);

// A senha precisa ter no mínimo 6 caracteres
if (strlen($senha) < 6) responder(false, 'A senha deve ter pelo menos 6 caracteres.', ['campo' => 'senha']);

// verificar e-mail
$usuarios = lerUsuarios();
if (isset($usuarios[$email])) responder(false, 'Este e-mail já está cadastrado.', ['campo' => 'email']);

// novo usuario
// O e-mail é usado como identificação de cada usuário
$usuarios[$email] = [
    'nome'    => $nome,
    'email'   => $email,
    'celular' => $celular,
  
    'senha'   => password_hash($senha, PASSWORD_DEFAULT),
];
salvarUsuarios($usuarios);


logar($usuarios[$email]);
responder(true, 'Conta criada!', ['usuario' => $_SESSION['usuario']]);
