<?php
require_once './verifica_login.php';
include_once './config/conexao.php';
include_once './classes/Noticia.php';

$obj        = new Noticia($db);
$erro       = '';
$categorias = ['Cinema', 'Séries', 'Streaming', 'Geral'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = (int)$_POST['id'];
    $titulo    = trim($_POST['titulo']   ?? '');
    $noticia   = trim($_POST['noticia']  ?? '');
    $categoria = $_POST['categoria']     ?? 'Geral';
    $imagem    = trim($_POST['imagem']   ?? '') ?: null;

    if (!$titulo || !$noticia) {
        $erro = 'Título e texto são obrigatórios.';
        $row = ['id'=>$id,'titulo'=>$titulo,'noticia'=>$noticia,'categoria'=>$categoria,'imagem'=>$imagem];
    } else {
        if ($obj->atualizar($id, $titulo, $noticia, $imagem, $categoria, $_SESSION['usuario_id'])) {
            header('Location: dashboard.php');
            exit();
        } else {
            $erro = 'Erro ao atualizar ou você não tem permissão.';
            $row = $obj->lerPorId($id);
        }
    }
} else {
    if (!isset($_GET['id'])) { header('Location: dashboard.php'); exit(); }
    $row = $obj->lerPorId((int)$_GET['id']);
    if (!$row || $row['autor'] != $_SESSION['usuario_id']) {
        header('Location: dashboard.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Notícia — CinePortal</title>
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

<main class="container" style="max-width:800px;">
    <div class="section-title" style="margin-top:1.5rem;">Editar Notícia</div>

    <?php if ($erro): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <div style="background:var(--card); border:1px solid var(--border); border-radius:var(--radius); padding:2rem;">
        <form method="POST">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <div class="form-group">
                <label>Título</label>
                <input type="text" name="titulo" required value="<?= htmlspecialchars($row['titulo']) ?>">
            </div>
            <div class="form-group">
                <label>Categoria</label>
                <select name="categoria">
                    <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat ?>" <?= $row['categoria']===$cat?'selected':'' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Texto da Notícia</label>
                <textarea name="noticia" required rows="10"><?= htmlspecialchars($row['noticia']) ?></textarea>
            </div>
            <div class="form-group">
                <label>URL da Imagem <span style="color:var(--text3);font-weight:400;">(opcional)</span></label>
                <input type="url" name="imagem" value="<?= htmlspecialchars($row['imagem'] ?? '') ?>">
            </div>
            <div style="display:flex; gap:1rem; margin-top:1rem;">
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                <a href="dashboard.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<footer class="site-footer">
    <strong>CinePortal</strong> — Cinema, Séries & Streaming &copy; <?= date('Y') ?>
</footer>

</body>
</html>
