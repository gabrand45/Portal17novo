<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit();
}
include_once './config/conexao.php';
include_once './classes/Usuario.php';

$erro    = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = new Usuario($db);
    $nome    = trim($_POST['nome']  ?? '');
    $sexo    = $_POST['sexo']       ?? '';
    $fone    = trim($_POST['fone']  ?? '');
    $email   = trim($_POST['email'] ?? '');
    $senha   = $_POST['senha']      ?? '';
    $confirma = $_POST['confirma'] ?? '';

    if (!$nome || !$sexo || !$fone || !$email || !$senha) {
        $erro = 'Preencha todos os campos obrigatórios.';
    } elseif ($senha !== $confirma) {
        $erro = 'As senhas não coincidem.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter no mínimo 6 caracteres.';
    } elseif ($usuario->emailExiste($email)) {
        $erro = 'Este e-mail já está cadastrado.';
    } else {
        if ($usuario->registrar($nome, $sexo, $fone, $email, $senha)) {
            $sucesso = 'Conta criada com sucesso! Faça login para continuar.';
        } else {
            $erro = 'Erro ao criar a conta. Tente novamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta — CinePortal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-page">
    <div class="form-box" style="max-width:520px;">
        <h1>Criar Conta</h1>
        <p class="subtitle">Junte-se ao CinePortal e publique suas notícias</p>

        <?php if ($erro):    ?><div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div><?php endif; ?>
        <?php if ($sucesso): ?><div class="alert alert-success"><?= htmlspecialchars($sucesso) ?> <a href="login.php">Fazer login</a></div><?php endif; ?>

        <?php if (!$sucesso): ?>
        <form method="POST">
            <div class="form-group">
                <label>Nome completo</label>
                <input type="text" name="nome" required value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Sexo</label>
                <div class="radio-group">
                    <label><input type="radio" name="sexo" value="M" <?= ($_POST['sexo']??'')==='M'?'checked':'' ?> required> Masculino</label>
                    <label><input type="radio" name="sexo" value="F" <?= ($_POST['sexo']??'')==='F'?'checked':'' ?>> Feminino</label>
                </div>
            </div>
            <div class="form-group">
                <label>Telefone</label>
                <input type="text" name="fone" placeholder="(00) 00000-0000" value="<?= htmlspecialchars($_POST['fone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" required minlength="6">
            </div>
            <div class="form-group">
                <label>Confirmar Senha</label>
                <input type="password" name="confirma" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Criar Conta</button>
        </form>
        <?php endif; ?>

        <div class="form-footer">
            Já tem conta? <a href="login.php">Fazer login</a><br><br>
            <a href="index.php" class="link-secondary">← Voltar ao portal</a>
        </div>
    </div>
</div>
</body>
</html>
