<?php
const USUARIOS_ARQUIVO = __DIR__ . '/usuarios.json';

function carregarUsuarios(): array
{
    if (!file_exists(USUARIOS_ARQUIVO)) {
        return [];
    }

    $conteudo = file_get_contents(USUARIOS_ARQUIVO);
    $usuarios = json_decode($conteudo, true);

    return is_array($usuarios) ? $usuarios : [];
}

function salvarUsuarios(array $usuarios): bool
{
    $json = json_encode($usuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    return file_put_contents(USUARIOS_ARQUIVO, $json) !== false;
}

function buscarUsuarioPorEmail(string $email): ?array
{
    foreach (carregarUsuarios() as $usuario) {
        if (strcasecmp($usuario['email'] ?? '', $email) === 0) {
            return $usuario;
        }
    }

    return null;
}

function proximoIdUsuario(array $usuarios): int
{
    $maiorId = 0;

    foreach ($usuarios as $usuario) {
        $maiorId = max($maiorId, (int) ($usuario['id'] ?? 0));
    }

    return $maiorId + 1;
}
