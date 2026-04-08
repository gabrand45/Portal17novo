<?php
require_once './verifica_login.php';
include_once './config/conexao.php';
include_once './classes/Noticia.php';

$erro = '';
$categorias = ['Cinema', 'Séries', 'Streaming', 'Geral'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $obj       = new Noticia($db);
    $titulo    = trim($_POST['titulo']    ?? '');
    $noticia   = trim($_POST['noticia']  ?? '');
    $categoria = $_POST['categoria']     ?? 'Geral';
    $imagem    = trim($_POST['imagem']   ?? '') ?: null;
    $autor     = $_SESSION['usuario_id'];

    if (!$titulo || !$noticia) {
        $erro = 'Título e texto da notícia são obrigatórios.';
    } elseif (!in_array($categoria, $categorias)) {
        $erro = 'Categoria inválida.';
    } else {
        if ($obj->criar($titulo, $noticia, $autor, $imagem, $categoria)) {
            header('Location: dashboard.php?sucesso=1');
            exit();
        } else {
            $erro = 'Erro ao salvar a notícia. Tente novamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Notícia — CinePortal</title>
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
    <div class="section-title" style="margin-top:1.5rem;">Nova Notícia</div>

    <?php if ($erro): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <div style="background:var(--card); border:1px solid var(--border); border-radius:var(--radius); padding:2rem;">
        <form method="POST">
            <div class="form-group">
                <label>Título da Notícia</label>
                <input type="text" name="titulo" required maxlength="255"
                       value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Categoria</label>
                <select name="categoria">
                    <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat ?>" <?= ($_POST['categoria']??'Geral')===$cat?'selected':'' ?>>
                        <?= $cat ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Texto da Notícia</label>
                <textarea name="noticia" required rows="10"><?= htmlspecialchars($_POST['noticia'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>URL da Imagem <span style="color:var(--text3);font-weight:400;">(opcional)</span></label>
                <input type="url" name="imagem" placeholder="https://exemplo.com/imagem.jpg"
                       value="<?= htmlspecialchars($_POST['imagem'] ?? '') ?>">
            </div>
            <div style="display:flex; gap:1rem; margin-top:1rem;">
                <button type="submit" class="btn btn-primary">Publicar Notícia</button>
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
