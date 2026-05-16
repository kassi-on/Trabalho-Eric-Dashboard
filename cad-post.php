<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Postagem</title>
    <link rel="stylesheet" href="dash.css">
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'menu.php'; ?>
        <main>
            <section class="card-form">
                <div class="form-header">
                    <h2 id="form-titulo">Nova Postagem</h2>
                    <p>Preencha os dados abaixo para registrar uma postagem.</p>
                </div>

                <form id="form-postagem">
                    <div class="form-group">
                        <label for="titulo">Titulo</label>
                        <input type="text" id="titulo" name="titulo" placeholder="Ex: Nome do titulo" required>
                    </div>

                    <div class="form-group">
                        <label for="conteudo">Conteudo</label>
                        <input type="text" id="conteudo" name="conteudo" placeholder="Ex: Resumo do conteudo" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group flex-1">
                            <label for="categoria">Categoria</label>
                            <input type="text" id="categoria" name="categoria" placeholder="Ex: Nome da categoria" required>
                        </div>
                        <div class="form-group flex-1">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="ativo">Ativo</option>
                                <option value="inativo">Inativo</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-save"><i class="fa-solid fa-floppy-disk"></i> Salvar Postagem</button>
                        <a href="postagens.php" class="btn-cancel">Cancelar</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
    <script src="crud-localstorage.js"></script>
    <script>
        iniciarFormularioPostagem();
    </script>
</body>
</html>
