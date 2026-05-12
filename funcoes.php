<?php
session_start();

function escapar($valor) {
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

function estaLogado() {
    return isset($_SESSION['logado']) && $_SESSION['logado'] === true;
}

function obterTodosItens($itens) {
    if (isset($_SESSION['novos_itens']) && is_array($_SESSION['novos_itens'])) {
        return $itens + $_SESSION['novos_itens'];
    }
    return $itens;
}

function filtrarPorCategoria($itens, $categoria) {
    $resultado = [];
    foreach ($itens as $id => $item) {
        if (strcasecmp($item['categoria'], $categoria) === 0) {
            $resultado[$id] = $item;
        }
    }
    return $resultado;
}

function proximoId($itens) {
    if (empty($itens)) {
        return 1;
    }
    return max(array_keys($itens)) + 1;
}

function formatarPreco($valor) {
    return 'R$ ' . number_format((float)$valor, 2, ',', '.');
}
