<?php
require_once './verifica_login.php';
include_once './config/conexao.php';
include_once './classes/Usuario.php';

$obj     = new Usuario($db);
$erro    = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = trim($_POST['nome']  ?? '');
    $sexo  = $_POST['sexo']       ?? '';
    $fone  = trim($_POST['fone']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $id    = $_SESSION['usuario_id'];

    if (!$nome || !$sexo || !$fone || !$email) {
        $erro = 'Todos os campos são obrigatórios.';
    } elseif ($obj->emailExiste($email, $id)) {
        $erro = 'Este e-mail já está em uso por outra conta.';
    } else {
        if ($obj->atualizar($id, $nome, $sexo, $fone, $email)) {
            $_SESSION['usuario_nome'] = $nome;
            $sucesso = 'Dados atualizados com sucesso!';
        } else {
            $erro = 'Erro ao atualizar os dados.';
        }
    }
}

$usuario = $obj->lerPorId($_SESSION['usuario_id']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Conta — CinePortal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="index.php" class="logo">Cine<span>Portal</span></a>
        <nav class="header-nav">
            <a href="dashboard.php">← Dashboard</a>
            <a href="logout.php" class="btn-danger">Sair</a>
        </nav>
    </div>
</header>

<div class="form-page">
    <div class="form-box" style="max-width:520px;">
        <h1>Minha Conta</h1>
        <p class="subtitle">Atualize seus dados de cadastro</p>

        <?php if ($erro):    ?><div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div><?php endif; ?>
        <?php if ($sucesso): ?><div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div><?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nome completo</label>
                <input type="text" name="nome" required value="<?= htmlspecialchars($usuario['nome']) ?>">
            </div>
            <div class="form-group">
                <label>Sexo</label>
                <div class="radio-group">
                    <label><input type="radio" name="sexo" value="M" <?= $usuario['sexo']==='M'?'checked':'' ?> required> Masculino</label>
                    <label><input type="radio" name="sexo" value="F" <?= $usuario['sexo']==='F'?'checked':'' ?>> Feminino</label>
                </div>
            </div>
            <div class="form-group">
                <label>Telefone</label>
                <input type="text" name="fone" value="<?= htmlspecialchars($usuario['fone']) ?>">
            </div>
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email" required value="<?= htmlspecialchars($usuario['email']) ?>">
            </div>
            <button type="submit" class="btn btn-primary btn-full">Salvar Alterações</button>
        </form>

        <div style="margin-top:1.5rem; padding-top:1.5rem; border-top:1px solid var(--border); text-align:center;">
            <a href="excluir_usuario.php" class="btn btn-danger-outline btn-sm"
               onclick="return confirm('Tem certeza que deseja excluir sua conta? Esta ação não pode ser desfeita!')">
                🗑️ Excluir minha conta
            </a>
        </div>
    </div>
</div>

</body>
</html>
