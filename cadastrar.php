<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta</title>
    <link rel="stylesheet" href="cadastro.css">
</head>
<body>
    <div class="register-container">
        <form class="register-form" action="insere-usuario.php" method="POST">
            <input type="hidden" name="origem" value="publico">
            <input type="hidden" name="nivel" value="1">

            <h1>Criar Conta</h1>

            <?php if (isset($_GET['erro'])): ?>
                <p class="error-alert">Nao foi possivel criar a conta. Verifique os dados informados.</p>
            <?php endif; ?>

            <div class="input-group">
                <label for="fullname">Nome Completo</label>
                <input type="text" id="fullname" name="nome" placeholder="Ex: Kassio Adriano" required>
            </div>

            <div class="input-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="seu@email.com" required>
            </div>

            <div class="input-group">
                <label for="password">Senha</label>
                <input type="password" id="password" name="senha" placeholder="Crie uma senha" required>
            </div>

            <div class="input-group">
                <label for="confirm-password">Confirmar Senha</label>
                <input type="password" id="confirm-password" name="confirmar_senha" placeholder="Repita a senha" required>
            </div>

            <button type="submit">Cadastrar</button>

            <p class="login-link">Ja tem uma conta? <a href="login.php">Faca login</a></p>
        </form>
    </div>
</body>
</html>
