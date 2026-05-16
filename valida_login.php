<?php
require_once __DIR__ . '/usuarios-store.php';

$userMaster = 'admin@blog.com';
$passMaster = '123456';

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($email === $userMaster && $senha === $passMaster) {
    header('Location: dashboard.php');
    exit();
}

$usuario = buscarUsuarioPorEmail($email);

if ($usuario !== null && password_verify($senha, $usuario['senha'] ?? '')) {
    header('Location: dashboard.php');
    exit();
}

header('Location: login.php?erro=1');
exit();
