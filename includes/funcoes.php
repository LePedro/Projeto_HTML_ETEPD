<?php

/**
 * Converte um valor para texto seguro para mostrar na tela.
 *
 * Protege contra códigos HTML digitados por alguém, que poderiam ser executados no navegador.
 *
 * @param mixed $texto Valor a ser mostrado.
 * @return string Texto com os caracteres especiais convertidos.
 */
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/**
 * Descreve quem está fazendo a ação, para a auditoria.
 *
 * @return string "usuario:" seguido do número do usuário logado, ou "visitante" se ninguém estiver logado.
 */
function autorAtual()
{
    if (isset($_SESSION['id_usuario'])) {
        return 'usuario:' . $_SESSION['id_usuario'];
    }

    return 'visitante';
}

/**
 * Grava uma linha na tabela auditoria_usuarios.
 *
 * @param PDO    $pdo        Conexão aberta com o banco.
 * @param int    $idUsuario  Número do usuário afetado pela ação.
 * @param string $acao       Tipo da ação, por exemplo CADASTRO ou BAIXA.
 * @param string $resultado  Resultado da ação, por exemplo "Sucesso".
 * @return void
 */
function registrarAuditoria($pdo, $idUsuario, $acao, $resultado)
{
    $stmt = $pdo->prepare(
        'INSERT INTO auditoria_usuarios (usuario_alvo_id, acao, autor, resultado) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$idUsuario, $acao, autorAtual(), $resultado]);
}

/**
 * Devolve o token de segurança da sessão, criando um se ainda não existir.
 *
 * O token protege formulários que alteram dados, impedindo que outro site envie a ação em nome do usuário.
 *
 * @return string Token aleatório de 64 caracteres.
 */
function csrfToken()
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Cria o campo escondido do formulário com o token de segurança.
 *
 * @return string Tag input do tipo hidden com o token.
 */
function csrfCampo()
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

/**
 * Confere se o token enviado pelo formulário é igual ao token da sessão.
 *
 * @return bool true se o token estiver correto, false se estiver ausente ou errado.
 */
function csrfValido()
{
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}
