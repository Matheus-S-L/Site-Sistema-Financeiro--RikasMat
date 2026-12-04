<?php


session_start();


header('Content-Type: application/json; charset=utf-8');


define('ARQUIVO', __DIR__ . '/usuarios.db.php');


define('PROTECAO', "<?php exit; ?>\n");


function responder($ok, $mensagem = '', $extra = [], $codigo = 200) {
    http_response_code($codigo);
    
    echo json_encode(array_merge(['ok' => $ok, 'mensagem' => $mensagem], $extra));
    exit; // para a execução aqui
}

// Lê o arquivo e devolve a lista de usuários cadastrados
function lerUsuarios() {

    // Se o arquivo ainda não existe, ninguém se cadastrou: devolve lista vazia
    if (!file_exists(ARQUIVO)) return [];
  
    $conteudo = substr(file_get_contents(ARQUIVO), strlen(PROTECAO));
  
    return json_decode($conteudo, true) ?: [];
}

// Grava a lista de usuários no arquivo
function salvarUsuarios($usuarios) {
    
    $conteudo = PROTECAO . json_encode($usuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
    if (file_put_contents(ARQUIVO, $conteudo, LOCK_EX) === false) {
        responder(false, 'Sem permissão para gravar o arquivo de usuários.', [], 500);
    }
}

// Pega um campo enviado pelo formulário
function campo($nome) {
    
    return isset($_POST[$nome]) && is_string($_POST[$nome]) ? trim($_POST[$nome]) : '';
}


function exigirPost() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        responder(false, 'Método não permitido.', [], 405);
    }
}

// Marca o usuário como logado
function logar($u) {
   
    session_regenerate_id(true);
    // Guarda os dados na sessão 
    $_SESSION['usuario'] = ['nome' => $u['nome'], 'email' => $u['email'], 'celular' => $u['celular']];
}
