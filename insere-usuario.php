<?php
require_once __DIR__ . '/usuarios-store.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cad-usuario.php');
    exit();
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';
$confirmarSenha = $_POST['confirmar_senha'] ?? $senha;
$nivel = $_POST['nivel'] ?? '1';
$origem = $_POST['origem'] ?? 'admin';

if ($nome === '' || $email === '' || $senha === '') {
    redirecionarComErro($origem, 'campos');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirecionarComErro($origem, 'email');
}

if ($senha !== $confirmarSenha) {
    redirecionarComErro($origem, 'senha');
}

if (buscarUsuarioPorEmail($email) !== null) {
    redirecionarComErro($origem, 'duplicado');
}

$usuarios = carregarUsuarios();

$usuarios[] = [
    'id' => proximoIdUsuario($usuarios),
    'nome' => $nome,
    'email' => $email,
    'senha' => password_hash($senha, PASSWORD_DEFAULT),
    'nivel' => $nivel === '2' ? '2' : '1',
    'status' => 'ativo',
    'criado_em' => date('Y-m-d H:i:s'),
];

if (!salvarUsuarios($usuarios)) {
    redirecionarComErro($origem, 'salvar');
}

if ($origem === 'publico') {
    header('Location: login.php?cadastro=sucesso');
} else {
    header('Location: usuarios.php?cadastro=sucesso');
}
exit();

function redirecionarComErro(string $origem, string $erro): void
{
    $pagina = $origem === 'publico' ? 'cadastrar.php' : 'cad-usuario.php';

    header("Location: {$pagina}?erro={$erro}");
    exit();
}
