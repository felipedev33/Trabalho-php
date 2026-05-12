<?php
require 'funcoes.php';
require 'dados.php';

$todosItens = obterTodosItens($itens);

require 'cabecalho.php';
?>

<div class="hero-banner">
    <div class="hero-conteudo">
        <h1>Moda &amp; Estilo</h1>
        <p>Nova coleção disponível</p>
    </div>
</div>

<div class="d-flex justify-content-between align-items-end mb-4">
    <h2 class="secao-titulo mb-0">Nosso Catálogo</h2>
    <span style="font-size:0.8rem; letter-spacing:1px; text-transform:uppercase; color:#999;"><?= count($todosItens) ?> peças</span>
</div>

<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 mb-4">
    <?php foreach ($todosItens as $id => $item): ?>
        <div class="col">
            <div class="produto-card">
                <img src="<?= escapar($item['imagem']) ?>" class="produto-img" alt="<?= escapar($item['titulo']) ?>">
                <div class="produto-info">
                    <div class="produto-categoria"><?= escapar($item['categoria']) ?></div>
                    <div class="produto-titulo"><?= escapar($item['titulo']) ?></div>
                    <div class="produto-preco"><?= formatarPreco($item['preco']) ?></div>
                    <a href="detalhes.php?id=<?= (int)$id ?>" class="btn-loja">Ver mais</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require 'rodape.php'; ?>
