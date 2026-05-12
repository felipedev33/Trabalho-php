<?php

$itens = [
    1 => [
        'id' => 1,
        'titulo' => 'Camiseta Básica Branca',
        'descricao' => 'Camiseta confeccionada em 100% algodão com acabamento premium. Modelagem regular, ideal para o dia a dia. Tecido macio e confortável com ótima durabilidade após lavagens.',
        'categoria' => 'Camisetas',
        'preco' => 49.90,
        'tamanho' => 'P, M, G, GG',
        'cor' => 'Branca',
        'imagem' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=500&fit=crop'
    ],
    2 => [
        'id' => 2,
        'titulo' => 'Calça Jeans Slim',
        'descricao' => 'Calça jeans com modelagem slim fit em tecido com elastano para maior conforto e liberdade de movimento. Lavagem escura moderna com cinco bolsos.',
        'categoria' => 'Calcas',
        'preco' => 129.90,
        'tamanho' => '36, 38, 40, 42, 44',
        'cor' => 'Azul Escuro',
        'imagem' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=400&h=500&fit=crop'
    ],
    3 => [
        'id' => 3,
        'titulo' => 'Vestido Floral Midi',
        'descricao' => 'Vestido midi com estampa floral exclusiva. Tecido leve e fluido, perfeito para ocasiões especiais e eventos ao ar livre. Decote V com manga curta.',
        'categoria' => 'Vestidos',
        'preco' => 159.90,
        'tamanho' => 'P, M, G',
        'cor' => 'Estampado',
        'imagem' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=400&h=500&fit=crop'
    ],
    4 => [
        'id' => 4,
        'titulo' => 'Jaqueta de Couro Sintético',
        'descricao' => 'Jaqueta estilo biker em couro sintético de alta qualidade. Forro interno macio, zíper frontal e bolsos laterais. Peça versátil e atemporal.',
        'categoria' => 'Jaquetas',
        'preco' => 299.90,
        'tamanho' => 'P, M, G, GG',
        'cor' => 'Preta',
        'imagem' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&h=500&fit=crop'
    ],
    5 => [
        'id' => 5,
        'titulo' => 'Saia Midi Plissada',
        'descricao' => 'Saia midi plissada com cintura elástica. Caimento elegante e versátil para diversas ocasiões, do trabalho ao lazer.',
        'categoria' => 'Saias',
        'preco' => 89.90,
        'tamanho' => 'P, M, G',
        'cor' => 'Rosa Claro',
        'imagem' => 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?w=400&h=500&fit=crop'
    ],
    6 => [
        'id' => 6,
        'titulo' => 'Moletom Oversized',
        'descricao' => 'Moletom com modelagem oversized em algodão flanelado. Capuz ajustável, bolso canguru frontal e punhos canelados. Conforto e estilo urbano.',
        'categoria' => 'Moletons',
        'preco' => 119.90,
        'tamanho' => 'M, G, GG, XG',
        'cor' => 'Cinza Mescla',
        'imagem' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=400&h=500&fit=crop'
    ],
    7 => [
        'id' => 7,
        'titulo' => 'Camisa Social Slim',
        'descricao' => 'Camisa social em tecido tricoline com modelagem slim. Ideal para ambientes formais e casuais. Colarinho estruturado e botões perolados.',
        'categoria' => 'Camisas',
        'preco' => 99.90,
        'tamanho' => 'P, M, G, GG',
        'cor' => 'Azul Claro',
        'imagem' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=400&h=500&fit=crop'
    ],
    8 => [
        'id' => 8,
        'titulo' => 'Short Jeans Destroyed',
        'descricao' => 'Short jeans com detalhes destroyed e barra desfiada. Cintura alta com fechamento em botão e zíper. Peça casual e descontraída.',
        'categoria' => 'Shorts',
        'preco' => 79.90,
        'tamanho' => '34, 36, 38, 40, 42',
        'cor' => 'Azul Médio',
        'imagem' => 'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?w=400&h=500&fit=crop'
    ]
];

$categorias = ['Camisetas', 'Calcas', 'Vestidos', 'Jaquetas', 'Saias', 'Moletons', 'Camisas', 'Shorts'];

$credenciais = [
    'usuario' => 'admin',
    'senha_hash' => password_hash('admin123', PASSWORD_DEFAULT)
];
