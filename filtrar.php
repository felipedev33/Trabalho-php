<?php
require 'funcoes.php';
require 'dados.php';

$todosItens = obterTodosItens($itens);
$resultados = $todosItens;
$categoriaSelecionada = '';

if (isset($_GET['categoria']) && !empty($_GET['categoria'])) {
    $categoriaSelecionada = trim($_GET['categoria']);
    $resultados = filtrarPorCategoria($todosItens, $categoriaSelecionada);
}

$todasCategorias = $categorias;
foreach ($todosItens as $item) {
    if (!in_array($item['categoria'], $todasCategorias)) {
        $todasCategorias[] = $item['categoria'];
    }
}

require 'cabecalho.php';
?>

<h2 class="secao-titulo mb-4">Filtrar por Categoria</h2>

<form method="GET" action="filtrar.php" class="card-form p-4 mb-4">
    <div class="row align-items-end g-3">
        <div class="col-md-8">
            <label for="categoria" class="form-label">Categoria</label>
            <select name="categoria" id="categoria" class="form-select">
                <option value="">Todas as Categorias</option>
                <?php foreach ($todasCategorias as $cat): ?>
                    <option value="<?= escapar($cat) ?>" <?= ($categoriaSelecionada === $cat) ? 'selected' : '' ?>>
                        <?= escapar($cat) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn-loja">
                <i class="bi bi-search"></i> Filtrar
            </button>
        </div>
    </div>
</form>

<?php if (!empty($categoriaSelecionada)): ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="mb-0" style="font-size:0.85rem; color:#888;">
            Resultados para: <strong style="color:var(--cor-texto);"><?= escapar($categoriaSelecionada) ?></strong>
            (<?= count($resultados) ?> item(ns))
        </p>
        <a href="filtrar.php" class="btn-loja-outline" style="font-size:0.7rem; padding:0.4rem 1rem;">Limpar filtro</a>
    </div>
<?php endif; ?>

<?php if (empty($resultados)): ?>
    <div class="alert alert-warning">
        Nenhum item encontrado para esta categoria.
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 mb-4">
        <?php foreach ($resultados as $id => $item): ?>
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
<?php endif; ?>

<?php require 'rodape.php'; ?>
