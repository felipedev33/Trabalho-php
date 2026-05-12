<?php
require 'funcoes.php';
require 'dados.php';

$todosItens = obterTodosItens($itens);

if (!isset($_GET['id']) || empty($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];

if (!isset($todosItens[$id])) {
    header('Location: index.php');
    exit;
}

$item = $todosItens[$id];

require 'cabecalho.php';
?>

<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb" style="font-size:0.82rem;">
        <li class="breadcrumb-item"><a href="index.php">Início</a></li>
        <li class="breadcrumb-item"><a href="filtrar.php?categoria=<?= urlencode($item['categoria']) ?>"><?= escapar($item['categoria']) ?></a></li>
        <li class="breadcrumb-item active"><?= escapar($item['titulo']) ?></li>
    </ol>
</nav>

<div class="row g-5">
    <div class="col-md-6">
        <img src="<?= escapar($item['imagem']) ?>" alt="<?= escapar($item['titulo']) ?>" style="width:100%; height:550px; object-fit:cover;">
    </div>
    <div class="col-md-6 d-flex flex-column justify-content-center">
        <div class="produto-categoria" style="font-size:0.75rem; letter-spacing:2.5px; color:var(--cor-destaque); text-transform:uppercase; margin-bottom:0.6rem;"><?= escapar($item['categoria']) ?></div>
        <h1 style="font-family:var(--fonte-titulo); font-size:2.5rem; font-weight:700; margin-bottom:0.5rem;"><?= escapar($item['titulo']) ?></h1>
        <p style="font-size:1.5rem; font-weight:500; margin-bottom:1.5rem;"><?= formatarPreco($item['preco']) ?></p>
        <p style="color:#666; line-height:1.8; margin-bottom:2rem;"><?= escapar($item['descricao']) ?></p>
        <div style="border-top:1px solid var(--cor-borda); border-bottom:1px solid var(--cor-borda); padding:1.2rem 0; margin-bottom:2rem;">
            <div class="row">
                <div class="col-6">
                    <p style="font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; color:#999; margin-bottom:0.3rem;">Tamanhos</p>
                    <p class="fw-bold mb-0"><?= escapar($item['tamanho']) ?></p>
                </div>
                <div class="col-6">
                    <p style="font-size:0.7rem; letter-spacing:2px; text-transform:uppercase; color:#999; margin-bottom:0.3rem;">Cor</p>
                    <p class="fw-bold mb-0"><?= escapar($item['cor']) ?></p>
                </div>
            </div>
        </div>
        <a href="index.php" class="btn-loja-outline" style="display:inline-block; width:auto;">
            <i class="bi bi-arrow-left"></i> Voltar ao Catálogo
        </a>
    </div>
</div>

<?php require 'rodape.php'; ?>
