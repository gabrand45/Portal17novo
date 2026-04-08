<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit();
}
include_once './config/conexao.php';
include_once './classes/Usuario.php';

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = new Usuario($db);
    $email   = trim($_POST['email'] ?? '');
    $senha   = $_POST['senha'] ?? '';
    $dados   = $usuario->login($email, $senha);
    if ($dados) {
        $_SESSION['usuario_id']   = $dados['id'];
        $_SESSION['usuario_nome'] = $dados['nome'];
        header('Location: dashboard.php');
        exit();
    } else {
        $erro = 'E-mail ou senha inválidos. Tente novamente.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — CinePortal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-page">
    <div class="form-box">
        <h1>Bem-vindo de volta</h1>
        <p class="subtitle">Entre na sua conta para publicar notícias</p>

        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Entrar</button>
        </form>

        <div class="form-footer">
            Não tem conta? <a href="cadastro.php">Criar conta grátis</a><br><br>
            <a href="index.php" class="link-secondary">← Voltar ao portal</a>
        </div>
    </div>
</div>
</body>
</html>
