<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moda &amp; Estilo - Loja de Roupas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --cor-fundo: #faf8f5;
            --cor-texto: #2c2c2c;
            --cor-destaque: #8b6f47;
            --cor-destaque-hover: #6e5636;
            --cor-borda: #e8e2da;
            --cor-card: #ffffff;
            --cor-nav: #2c2c2c;
            --fonte-titulo: 'Cormorant Garamond', Georgia, serif;
            --fonte-corpo: 'Inter', -apple-system, sans-serif;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background-color: var(--cor-fundo); font-family: var(--fonte-corpo); color: var(--cor-texto); font-size: 0.95rem; }
        h1, h2, h3, h4, h5 { font-family: var(--fonte-titulo); }

        .navbar-loja {
            background-color: var(--cor-nav);
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .navbar-loja .navbar-brand {
            font-family: var(--fonte-titulo);
            font-weight: 700;
            font-size: 1.6rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #fff !important;
        }
        .navbar-loja .nav-link {
            font-family: var(--fonte-corpo);
            font-weight: 400;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.75) !important;
            padding: 0.5rem 1rem !important;
            transition: color 0.2s;
        }
        .navbar-loja .nav-link:hover { color: #fff !important; }

        .produto-card {
            background: var(--cor-card);
            border: 1px solid var(--cor-borda);
            border-radius: 2px;
            overflow: hidden;
            transition: box-shadow 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .produto-card:hover {
            box-shadow: 0 12px 40px rgba(0,0,0,0.08);
        }
        .produto-card .produto-img {
            width: 100%;
            height: 340px;
            object-fit: cover;
            display: block;
        }
        .produto-card .produto-info {
            padding: 1.2rem 1rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        .produto-card .produto-categoria {
            font-size: 0.7rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--cor-destaque);
            font-weight: 500;
            margin-bottom: 0.4rem;
        }
        .produto-card .produto-titulo {
            font-family: var(--fonte-titulo);
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--cor-texto);
        }
        .produto-card .produto-preco {
            font-size: 1rem;
            font-weight: 500;
            color: var(--cor-texto);
            margin-top: auto;
            margin-bottom: 0.8rem;
        }

        .btn-loja {
            background-color: var(--cor-nav);
            color: #fff;
            border: none;
            border-radius: 0;
            font-size: 0.78rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-family: var(--fonte-corpo);
            font-weight: 500;
            padding: 0.7rem 1.5rem;
            transition: background-color 0.2s;
            display: block;
            width: 100%;
            text-align: center;
            text-decoration: none;
        }
        .btn-loja:hover { background-color: var(--cor-destaque); color: #fff; }

        .btn-loja-outline {
            background: transparent;
            color: var(--cor-nav);
            border: 1px solid var(--cor-nav);
            border-radius: 0;
            font-size: 0.78rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-family: var(--fonte-corpo);
            font-weight: 500;
            padding: 0.65rem 1.5rem;
            transition: all 0.2s;
            text-decoration: none;
        }
        .btn-loja-outline:hover { background: var(--cor-nav); color: #fff; }

        .secao-titulo {
            font-family: var(--fonte-titulo);
            font-size: 2rem;
            font-weight: 600;
            color: var(--cor-texto);
        }

        .badge-cat {
            background-color: var(--cor-destaque) !important;
            font-family: var(--fonte-corpo);
            font-size: 0.68rem;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            font-weight: 500;
            border-radius: 0;
            padding: 0.35rem 0.7rem;
        }

        .card-form {
            background: var(--cor-card);
            border: 1px solid var(--cor-borda);
            border-radius: 2px;
        }
        .card-form .card-header {
            background: var(--cor-nav);
            color: #fff;
            border-radius: 0;
            font-family: var(--fonte-titulo);
            font-size: 1.2rem;
            letter-spacing: 1px;
        }

        .form-control, .form-select {
            border-radius: 0;
            border-color: var(--cor-borda);
            font-family: var(--fonte-corpo);
            font-size: 0.9rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--cor-destaque);
            box-shadow: 0 0 0 2px rgba(139,111,71,0.15);
        }
        .form-label { font-weight: 500; font-size: 0.85rem; letter-spacing: 0.5px; }

        .alert { border-radius: 0; font-size: 0.9rem; }

        .tabela-admin { border: 1px solid var(--cor-borda); }
        .tabela-admin thead { background: var(--cor-nav); color: #fff; }
        .tabela-admin th, .tabela-admin td { font-size: 0.88rem; vertical-align: middle; }

        footer.rodape {
            background-color: var(--cor-nav);
            color: rgba(255,255,255,0.5);
            font-size: 0.82rem;
            letter-spacing: 1px;
        }

        .breadcrumb a { color: var(--cor-destaque); text-decoration: none; }
        .breadcrumb a:hover { color: var(--cor-destaque-hover); text-decoration: underline; }

        .hero-banner {
            position: relative;
            background: url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1400&h=400&fit=crop') center/cover no-repeat;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .hero-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.45);
        }
        .hero-banner .hero-conteudo {
            position: relative;
            z-index: 1;
            color: #fff;
        }
        .hero-banner .hero-conteudo h1 {
            font-family: var(--fonte-titulo);
            font-size: 3rem;
            font-weight: 700;
            letter-spacing: 4px;
            text-transform: uppercase;
        }
        .hero-banner .hero-conteudo p {
            font-family: var(--fonte-corpo);
            font-size: 0.9rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            opacity: 0.85;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-loja">
    <div class="container">
        <a class="navbar-brand" href="index.php">Moda &amp; Estilo</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>
                <li class="nav-item"><a class="nav-link" href="filtrar.php">Catálogo</a></li>
                <?php if (estaLogado()): ?>
                    <li class="nav-item"><a class="nav-link" href="protegido.php">Painel</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php?sair=1">Sair</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">Entrar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container my-4">
