<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de login</title>
     <link rel="stylesheet" href="login.css">
</head>
<body>
     
    <div class="login-container">
        <?php if (isset($_GET['erro'])): ?>
        <p class="error-alert">Usuário ou senha incorretos!</p>
        <?php endif;?>
        <?php if (isset($_GET['cadastro'])): ?>
        <p class="success-alert">Conta criada com sucesso. Faca login para continuar.</p>
        <?php endif;?>

            <h1>Login</h1>
            <h3>Seja Bem-Vindo(a)</h3></br>
            <div class="input-group">
                <form action="valida_login.php" method="POST">
                <label for="username">E-mail</label>
                <input type="email" name="email"id="username" placeholder="Digite seu e-mail" required>
            </div>
            <div class="input-group">
                <label for="password">Senha</label>
                <input type="password" name="senha" id="pass" placeholder="Digite sua senha" required>
                <span id = "icone-olho" style="cursor: pointer; margin-left: -30px;">👁️</span>
            </div>
            <button type="submit">Entrar</button>
            <p class="signup-link">Não tem conta? <a href="cadastrar.php">Cadastre-se</a></p>
        </form>
    </div>
    <script>
    const inputSenha = document.getElementById('pass');
    const iconeOlho = document.getElementById('icone-olho');

    iconeOlho.addEventListener('click', function() {
        // Se o tipo atual for password, mostramos a senha
        if (inputSenha.type === 'password') {
            inputSenha.type = 'text';
            iconeOlho.innerText = '🫣';
        } else {
            // Se for texto, ocultamos novamente
            inputSenha.type = 'password';
            iconeOlho.innerText = '👁️';
        }
    });
</script>
</body>
</html>
