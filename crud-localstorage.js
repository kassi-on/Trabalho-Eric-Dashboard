const crudStorage = {
    usuarios: "dashboard_usuarios",
    categorias: "dashboard_categorias",
    postagens: "dashboard_postagens"
};

const sementes = {
    usuarios: [
        {
            id: 1,
            nome: "Kassio Adriano",
            email: "kassio@unifev.edu.br",
            senha: "123456",
            nivel: "2",
            status: "ativo"
        },
        {
            id: 2,
            nome: "Adriano",
            email: "adriano.silva@email.com",
            senha: "123456",
            nivel: "1",
            status: "inativo"
        }
    ],
    categorias: [
        { id: 1, nome: "Usuario", status: "ativo" },
        { id: 2, nome: "Suporte", status: "inativo" }
    ],
    postagens: [
        {
            id: 1,
            titulo: "Nova IA do momento",
            conteudo: "IA de traducao",
            categoria: "Novidades",
            status: "ativo"
        },
        {
            id: 2,
            titulo: "Crise no Mercado de Hardware",
            conteudo: "Investimento",
            categoria: "Novidades",
            status: "inativo"
        }
    ]
};

function carregarDados(tipo) {
    const chave = crudStorage[tipo];
    const armazenado = localStorage.getItem(chave);

    if (armazenado === null && sementes[tipo]) {
        salvarDados(tipo, sementes[tipo]);
        return [...sementes[tipo]];
    }

    return JSON.parse(armazenado) || [];
}

function salvarDados(tipo, dados) {
    localStorage.setItem(crudStorage[tipo], JSON.stringify(dados));
}

function buscarRegistro(tipo, id) {
    return carregarDados(tipo).find((item) => Number(item.id) === Number(id));
}

function proximoId(dados) {
    return dados.length ? Math.max(...dados.map((item) => Number(item.id))) + 1 : 1;
}

function textoStatus(status) {
    return status === "inativo" ? "Inativo" : "Ativo";
}

function classeStatus(status) {
    return status === "inativo" ? "inativo" : "ativo";
}

function criarCelula(texto) {
    const td = document.createElement("td");
    td.textContent = texto;
    return td;
}

function criarStatus(status) {
    const td = document.createElement("td");
    const span = document.createElement("span");

    span.className = `badge ${classeStatus(status)}`;
    span.textContent = textoStatus(status);
    td.appendChild(span);

    return td;
}

function criarBotaoAcao(icone, titulo, aoClicar) {
    const botao = document.createElement("button");
    const i = document.createElement("i");

    botao.className = "btn-icon";
    botao.type = "button";
    botao.title = titulo;
    i.className = `fa-solid ${icone}`;

    botao.appendChild(i);
    botao.addEventListener("click", aoClicar);

    return botao;
}

function criarAcoes(tipo, registro, paginaCadastro) {
    const td = document.createElement("td");

    td.appendChild(criarBotaoAcao("fa-pen-to-square", "Editar", () => {
        window.location.href = `${paginaCadastro}?id=${registro.id}`;
    }));

    td.appendChild(criarBotaoAcao("fa-trash", "Excluir", () => {
        excluirRegistro(tipo, registro.id);
    }));

    td.appendChild(criarBotaoAcao("fa-eye", "Visualizar", () => {
        visualizarRegistro(tipo, registro);
    }));

    return td;
}

function excluirRegistro(tipo, id) {
    if (!confirm("Deseja realmente excluir este registro?")) {
        return;
    }

    const dados = carregarDados(tipo).filter((item) => Number(item.id) !== Number(id));
    salvarDados(tipo, dados);
    window.location.reload();
}

function visualizarRegistro(tipo, registro) {
    const mensagens = {
        usuarios: `Nome: ${registro.nome}\nE-mail: ${registro.email}\nAcesso: ${registro.nivel === "2" ? "Administrador" : "Usuario"}\nStatus: ${textoStatus(registro.status)}`,
        categorias: `Nome: ${registro.nome}\nStatus: ${textoStatus(registro.status)}`,
        postagens: `Titulo: ${registro.titulo}\nConteudo: ${registro.conteudo}\nCategoria: ${registro.categoria}\nStatus: ${textoStatus(registro.status)}`
    };

    alert(mensagens[tipo]);
}

function renderizarUsuarios() {
    const tbody = document.getElementById("usuarios-tbody");
    const total = document.getElementById("usuarios-total");
    const dados = carregarDados("usuarios");

    tbody.innerHTML = "";

    if (dados.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" align="center">Nenhum usuario cadastrado.</td></tr>';
    }

    dados.forEach((usuario) => {
        const tr = document.createElement("tr");

        tr.appendChild(criarCelula(String(usuario.id).padStart(2, "0")));
        tr.appendChild(criarCelula(usuario.nome));
        tr.appendChild(criarCelula(usuario.email));
        tr.appendChild(criarCelula(usuario.nivel === "2" ? "Administrador" : "Usuario"));
        tr.appendChild(criarStatus(usuario.status));
        tr.appendChild(criarAcoes("usuarios", usuario, "cad-usuario.php"));

        tbody.appendChild(tr);
    });

    total.textContent = `Total de registros: ${dados.length}`;
}

function renderizarCategorias() {
    const tbody = document.getElementById("categorias-tbody");
    const total = document.getElementById("categorias-total");
    const dados = carregarDados("categorias");

    tbody.innerHTML = "";

    if (dados.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" align="center">Nenhuma categoria cadastrada.</td></tr>';
    }

    dados.forEach((categoria) => {
        const tr = document.createElement("tr");

        tr.appendChild(criarCelula(String(categoria.id).padStart(2, "0")));
        tr.appendChild(criarCelula(categoria.nome));
        tr.appendChild(criarStatus(categoria.status));
        tr.appendChild(criarAcoes("categorias", categoria, "cad-cate.php"));

        tbody.appendChild(tr);
    });

    total.textContent = `Total de registros: ${dados.length}`;
}

function renderizarPostagens() {
    const tbody = document.getElementById("postagens-tbody");
    const total = document.getElementById("postagens-total");
    const dados = carregarDados("postagens");

    tbody.innerHTML = "";

    if (dados.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" align="center">Nenhuma postagem cadastrada.</td></tr>';
    }

    dados.forEach((postagem) => {
        const tr = document.createElement("tr");

        tr.appendChild(criarCelula(String(postagem.id).padStart(2, "0")));
        tr.appendChild(criarCelula(postagem.titulo));
        tr.appendChild(criarCelula(postagem.conteudo));
        tr.appendChild(criarCelula(postagem.categoria));
        tr.appendChild(criarStatus(postagem.status));
        tr.appendChild(criarAcoes("postagens", postagem, "cad-post.php"));

        tbody.appendChild(tr);
    });

    total.textContent = `Total de registros: ${dados.length}`;
}

function idDaUrl() {
    return new URLSearchParams(window.location.search).get("id");
}

function iniciarFormularioUsuario(opcoes = {}) {
    const form = document.getElementById("form-usuario");
    const campos = form.elements;
    const id = idDaUrl();
    let usuario = id ? buscarRegistro("usuarios", id) : null;
    const permanecerNaPagina = opcoes.permanecerNaPagina === true;

    if (usuario) {
        document.getElementById("form-titulo").textContent = "Editar Usuario";
        campos.nome.value = usuario.nome;
        campos.email.value = usuario.email;
        campos.senha.value = usuario.senha;
        campos.nivel.value = usuario.nivel;
        campos.status.value = usuario.status;
    }

    form.addEventListener("submit", (event) => {
        event.preventDefault();

        const dados = carregarDados("usuarios");
        const registro = {
            id: usuario ? usuario.id : proximoId(dados),
            nome: campos.nome.value.trim(),
            email: campos.email.value.trim(),
            senha: campos.senha.value,
            nivel: campos.nivel.value,
            status: campos.status.value
        };

        salvarRegistro("usuarios", dados, registro);

        if (permanecerNaPagina) {
            form.reset();
            usuario = null;
            document.getElementById("form-titulo").textContent = "Novo Usuario";
            window.history.replaceState({}, "", "cad-usuario.php");
            renderizarUsuarios();
            return;
        }

        window.location.href = "usuarios.php";
    });
}

function iniciarFormularioCategoria() {
    const form = document.getElementById("form-categoria");
    const campos = form.elements;
    const id = idDaUrl();
    const categoria = id ? buscarRegistro("categorias", id) : null;

    if (categoria) {
        document.getElementById("form-titulo").textContent = "Editar Categoria";
        campos.nome.value = categoria.nome;
        campos.status.value = categoria.status;
    }

    form.addEventListener("submit", (event) => {
        event.preventDefault();

        const dados = carregarDados("categorias");
        const registro = {
            id: categoria ? categoria.id : proximoId(dados),
            nome: campos.nome.value.trim(),
            status: campos.status.value
        };

        salvarRegistro("categorias", dados, registro);
        window.location.href = "categorias.php";
    });
}

function iniciarFormularioPostagem() {
    const form = document.getElementById("form-postagem");
    const campos = form.elements;
    const id = idDaUrl();
    const postagem = id ? buscarRegistro("postagens", id) : null;

    if (postagem) {
        document.getElementById("form-titulo").textContent = "Editar Postagem";
        campos.titulo.value = postagem.titulo;
        campos.conteudo.value = postagem.conteudo;
        campos.categoria.value = postagem.categoria;
        campos.status.value = postagem.status;
    }

    form.addEventListener("submit", (event) => {
        event.preventDefault();

        const dados = carregarDados("postagens");
        const registro = {
            id: postagem ? postagem.id : proximoId(dados),
            titulo: campos.titulo.value.trim(),
            conteudo: campos.conteudo.value.trim(),
            categoria: campos.categoria.value.trim(),
            status: campos.status.value
        };

        salvarRegistro("postagens", dados, registro);
        window.location.href = "postagens.php";
    });
}

function salvarRegistro(tipo, dados, registro) {
    const index = dados.findIndex((item) => Number(item.id) === Number(registro.id));

    if (index >= 0) {
        dados[index] = registro;
    } else {
        dados.push(registro);
    }

    salvarDados(tipo, dados);
}
