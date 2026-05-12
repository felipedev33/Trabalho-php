<?php
require 'funcoes.php';
require 'dados.php';

if (isset($_GET['sair'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

if (estaLogado()) {
    header('Location: protegido.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
    $senha = isset($_POST['senha']) ? $_POST['senha'] : '';

    if (empty($usuario) || empty($senha)) {
        $erro = 'Preencha todos os campos.';
    } elseif ($usuario === $credenciais['usuario'] && password_verify($senha, $credenciais['senha_hash'])) {
        $_SESSION['logado'] = true;
        $_SESSION['usuario'] = $usuario;
        header('Location: protegido.php');
        exit;
    } else {
        $erro = 'Usuário ou senha inválidos.';
    }
}

require 'cabecalho.php';
?>

<div class="row justify-content-center" style="margin-top:4rem;">
    <div class="col-md-5 col-lg-4">
        <div class="text-center mb-4">
            <h2 style="font-family:var(--fonte-titulo); font-size:2.2rem; font-weight:700; letter-spacing:2px;">Entrar</h2>
            <p style="font-size:0.85rem; color:#999;">Acesse a área administrativa</p>
        </div>

        <div class="card-form p-4">
            <?php if (!empty($erro)): ?>
                <div class="alert alert-danger">
                    <?= escapar($erro) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="mb-3">
                    <label for="usuario" class="form-label">Usuário</label>
                    <input type="text" name="usuario" id="usuario" class="form-control" placeholder="Digite seu usuário" required>
                </div>
                <div class="mb-4">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" name="senha" id="senha" class="form-control" placeholder="Digite sua senha" required>
                </div>
                <button type="submit" class="btn-loja">Entrar</button>
            </form>
        </div>
    </div>
</div>

<?php require 'rodape.php'; ?>
