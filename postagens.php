<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postagens</title>
    <link rel="stylesheet" href="dash.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="tabelas.css">
    <link rel="stylesheet" href="btn.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'menu.php'; ?>
        <main>
            <div class="header-content">
                <div class="header-title">
                    <h2>Gestao de Postagens</h2>
                    <p>Visualize e gerencie as postagens...</p>
                </div>
                <a href="cad-post.php" class="btnadd"><i class="fa-solid fa-plus"></i> Adicionar Postagem</a>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Titulo</th>
                            <th>Conteudo</th>
                            <th>Categoria</th>
                            <th>Status</th>
                            <th>Acoes</th>
                        </tr>
                    </thead>
                    <tbody id="postagens-tbody"></tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6" align="right" id="postagens-total">Total de registros: 0</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </main>
    </div>
    <?php include 'rodape.php'; ?>
    <script src="crud-localstorage.js"></script>
    <script>
        renderizarPostagens();
    </script>
</body>
</html>
