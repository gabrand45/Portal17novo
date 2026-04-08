<?php
session_start();
include_once './config/conexao.php';
include_once './classes/Noticia.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$obj     = new Noticia($db);
$noticia = $obj->lerPorId((int)$_GET['id']);

if (!$noticia) {
    header('Location: index.php');
    exit();
}

function badge($cat) {
    $map = ['Cinema'=>'cinema','Séries'=>'series','Streaming'=>'streaming','Geral'=>'geral'];
    return $map[$cat] ?? 'geral';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($noticia['titulo']) ?> — CinePortal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="index.php" class="logo">Cine<span>Portal</span></a>
        <nav class="header-nav">
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="nova_noticia.php" class="btn-destaque">+ Nova Notícia</a>
                <a href="logout.php" class="btn-danger">Sair</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="cadastro.php" class="btn-destaque">Criar Conta</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container" style="max-width: 860px;">
    <div style="margin-bottom: 1.5rem;">
        <a href="index.php" class="link-secondary">← Voltar para as notícias</a>
    </div>

    <article>
        <div class="noticia-header">
            <span class="badge-cat badge-<?= badge($noticia['categoria']) ?>"><?= htmlspecialchars($noticia['categoria']) ?></span>
            <h1 class="noticia-titulo"><?= htmlspecialchars($noticia['titulo']) ?></h1>
            <div class="noticia-meta">
                <span>Por <strong><?= htmlspecialchars($noticia['nome_autor']) ?></strong></span>
                <span><?= date('d \d\e F \d\e Y \à\s H:i', strtotime($noticia['data'])) ?></span>
            </div>
        </div>

        <?php if ($noticia['imagem']): ?>
            <img src="<?= htmlspecialchars($noticia['imagem']) ?>" alt="Imagem da notícia" class="noticia-imagem">
        <?php else: ?>
            <div class="noticia-imagem-placeholder">🎬</div>
        <?php endif; ?>

        <div class="noticia-corpo">
            <?php
            $paragrafos = explode("\n", nl2br(htmlspecialchars($noticia['noticia'])));
            foreach ($paragrafos as $p) {
                $p = trim($p);
                if ($p) echo "<p>$p</p>";
            }
            ?>
        </div>

        <?php if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] == $noticia['autor']): ?>
        <div style="display:flex; gap:0.75rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
            <a href="editar_noticia.php?id=<?= $noticia['id'] ?>" class="btn btn-outline">✏️ Editar</a>
            <a href="excluir_noticia.php?id=<?= $noticia['id'] ?>" class="btn btn-danger-outline"
               onclick="return confirm('Tem certeza que deseja excluir esta notícia?')">🗑️ Excluir</a>
        </div>
        <?php endif; ?>
    </article>
</main>

<footer class="site-footer">
    <strong>CinePortal</strong> — Cinema, Séries & Streaming &copy; <?= date('Y') ?>
</footer>

</body>
</html>
