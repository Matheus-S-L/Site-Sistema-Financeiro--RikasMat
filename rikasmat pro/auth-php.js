// Liga o RikasMat ao PHP.


async function chamarPHP(arquivo, dados) {
    const opcoes = dados ? { method: 'POST', body: new URLSearchParams(dados) } : {};
    const resposta = await fetch(arquivo, opcoes);
    return resposta.json();
}

function mostrarErro(campo, mensagem) {
    document.getElementById(`err-${campo}`).textContent = mensagem;
    document.getElementById(`box-${campo}`).classList.add('is-invalid');
}

function aplicarUsuario(usuario) {
    state.nome = usuario.nome;
    state.email = usuario.email;
    state.celular = usuario.celular;
}

async function validateAuth() {
    clearAuthErrors();
    const cadastro = state.authMode === 'register';
    const valor = id => document.getElementById(id).value;

    const dados = { email: valor('input-email').trim(), senha: valor('input-senha') };

    if (cadastro) {
        dados.nome = valor('input-nome').trim();
        dados.celular = valor('input-celular');
        if (dados.senha !== valor('input-confirmar')) {
            mostrarErro('confirmar', 'As senhas não coincidem.');
            return;
        }
    }

    try {
        const r = await chamarPHP(cadastro ? 'cadastro.php' : 'login.php', dados);
        if (!r.ok) {
            mostrarErro(r.campo || 'email', r.mensagem);
            return;
        }
        aplicarUsuario(r.usuario);
        document.getElementById('input-senha').value = '';
        document.getElementById('input-confirmar').value = '';
        goToScreen('postLoginWelcome');
    } catch (e) {
        mostrarErro('email', 'Não foi possível falar com o PHP. Abra o site pelo localhost.');
    }
}

async function sairDaConta() {
    if (!confirm('Você quer sair da conta?')) return;
    try {
        await chamarPHP('logout.php', {});
        location.reload(); // limpa os dados da tela
    } catch (e) {
        alert('Não foi possível sair. Verifique o servidor PHP.');
    }
}

// Se a pessoa já estava logada, pula a tela de login
chamarPHP('sessao.php')
    .then(r => {
        if (r.ok) {
            aplicarUsuario(r.usuario);
            goToScreen('postLoginWelcome');
        }
    })
    .catch(() => console.warn('PHP não encontrado.'));
