<?php
require 'funcoes.php';
require 'dados.php';

if (!estaLogado()) {
    header('Location: login.php');
    exit;
}

$todosItens = obterTodosItens($itens);
$mensagem = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = isset($_POST['titulo']) ? trim($_POST['titulo']) : '';
    $descricao = isset($_POST['descricao']) ? trim($_POST['descricao']) : '';
    $categoria = isset($_POST['categoria']) ? trim($_POST['categoria']) : '';
    $preco = isset($_POST['preco']) ? trim($_POST['preco']) : '';
    $tamanho = isset($_POST['tamanho']) ? trim($_POST['tamanho']) : '';
    $cor = isset($_POST['cor']) ? trim($_POST['cor']) : '';
    $imagem = isset($_POST['imagem']) ? trim($_POST['imagem']) : '';

    if (empty($titulo) || empty($descricao) || empty($categoria) || empty($preco) || empty($tamanho) || empty($cor)) {
        $erro = 'Preencha todos os campos obrigatórios.';
    } elseif (!is_numeric($preco) || (float)$preco <= 0) {
        $erro = 'O preço deve ser um valor numérico positivo.';
    } elseif (!empty($imagem) && !filter_var($imagem, FILTER_VALIDATE_URL)) {
        $erro = 'Informe uma URL de imagem válida.';
    } else {
        if (empty($imagem)) {
            $imagem = 'https://placehold.co/400x500/dee2e6/495057?text=' . urlencode($titulo);
        }

        $novoId = proximoId($todosItens);

        $novoItem = [
            'id' => $novoId,
            'titulo' => $titulo,
            'descricao' => $descricao,
            'categoria' => $categoria,
            'preco' => (float)$preco,
            'tamanho' => $tamanho,
            'cor' => $cor,
            'imagem' => $imagem
        ];

        if (!isset($_SESSION['novos_itens'])) {
            $_SESSION['novos_itens'] = [];
        }

        $_SESSION['novos_itens'][$novoId] = $novoItem;
        $mensagem = 'Item "' . $titulo . '" cadastrado com sucesso!';
        $todosItens = obterTodosItens($itens);
    }
}

require 'cabecalho.php';
?>

<div class="d-flex justify-content-between align-items-end mb-4">
    <div>
        <h2 class="secao-titulo mb-1">Área Restrita</h2>
        <p style="font-size:0.82rem; color:#999; margin:0;">Logado como <strong style="color:var(--cor-destaque);"><?= escapar($_SESSION['usuario']) ?></strong></p>
    </div>
    <a href="login.php?sair=1" class="btn-loja-outline" style="font-size:0.7rem; padding:0.4rem 1rem;">Sair</a>
</div>

<div class="card-form mb-5">
    <div class="card-header p-3">Cadastrar Novo Item</div>
    <div class="p-4">

        <?php if (!empty($mensagem)): ?>
            <div class="alert alert-success"><?= escapar($mensagem) ?></div>
        <?php endif; ?>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= escapar($erro) ?></div>
        <?php endif; ?>

        <form method="POST" action="protegido.php">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="titulo" class="form-label">Título *</label>
                    <input type="text" name="titulo" id="titulo" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="categoria" class="form-label">Categoria *</label>
                    <input type="text" name="categoria" id="categoria" class="form-control" placeholder="Ex: Camisetas, Calças..." required>
                </div>
                <div class="col-12">
                    <label for="descricao" class="form-label">Descrição *</label>
                    <textarea name="descricao" id="descricao" class="form-control" rows="3" required></textarea>
                </div>
                <div class="col-md-4">
                    <label for="preco" class="form-label">Preço (R$) *</label>
                    <input type="text" name="preco" id="preco" class="form-control" placeholder="Ex: 99.90" required>
                </div>
                <div class="col-md-4">
                    <label for="tamanho" class="form-label">Tamanhos *</label>
                    <input type="text" name="tamanho" id="tamanho" class="form-control" placeholder="Ex: P, M, G, GG" required>
                </div>
                <div class="col-md-4">
                    <label for="cor" class="form-label">Cor *</label>
                    <input type="text" name="cor" id="cor" class="form-control" required>
                </div>
                <div class="col-12">
                    <label for="imagem" class="form-label">URL da Imagem <small style="color:#aaa;">(opcional)</small></label>
                    <input type="url" name="imagem" id="imagem" class="form-control" placeholder="https://exemplo.com/imagem.jpg">
                </div>
                <div class="col-12 mt-2">
                    <button type="submit" class="btn-loja" style="width:auto; display:inline-block; padding:0.7rem 2.5rem;">Cadastrar Item</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="d-flex justify-content-between align-items-end mb-3">
    <h3 class="secao-titulo mb-0">Itens no Catálogo</h3>
    <span style="font-size:0.8rem; color:#999; letter-spacing:1px; text-transform:uppercase;"><?= count($todosItens) ?> peças</span>
</div>
<div class="table-responsive mb-4">
    <table class="table tabela-admin align-middle mb-0">
        <thead>
            <tr>
                <th style="width:50px;">ID</th>
                <th style="width:70px;">Imagem</th>
                <th>Título</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th style="width:80px;">Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($todosItens as $id => $item): ?>
                <tr>
                    <td><?= (int)$id ?></td>
                    <td>
                        <img src="<?= escapar($item['imagem']) ?>" alt="<?= escapar($item['titulo']) ?>"
                             style="width:50px; height:60px; object-fit:cover;">
                    </td>
                    <td class="fw-bold"><?= escapar($item['titulo']) ?></td>
                    <td><span class="badge badge-cat"><?= escapar($item['categoria']) ?></span></td>
                    <td><?= formatarPreco($item['preco']) ?></td>
                    <td>
                        <a href="detalhes.php?id=<?= (int)$id ?>" class="btn-loja-outline" style="font-size:0.68rem; padding:0.3rem 0.7rem;">Ver</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require 'rodape.php'; ?>
