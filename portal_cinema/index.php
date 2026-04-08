<?php
session_start();
include_once './config/conexao.php';
include_once './classes/Noticia.php';

$noticia = new Noticia($db);

$categoria_filtro = $_GET['categoria'] ?? '';
if ($categoria_filtro && in_array($categoria_filtro, ['Cinema', 'Séries', 'Streaming', 'Geral'])) {
    $noticias = $noticia->listarPorCategoria($categoria_filtro);
} else {
    $noticias = $noticia->listarPublicas();
    $categoria_filtro = '';
}

function badge($cat) {
    $map = [
        'Cinema'    => 'cinema',
        'Séries'    => 'series',
        'Streaming' => 'streaming',
        'Geral'     => 'geral',
    ];
    return $map[$cat] ?? 'geral';
}

function icone($cat) {
    $map = [
        'Cinema'    => '🎬',
        'Séries'    => '📺',
        'Streaming' => '▶️',
        'Geral'     => '🎭',
    ];
    return $map[$cat] ?? '🎭';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CinePortal — Cinema, Séries & Streaming</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- HEADER -->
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

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <h1>Cinema, Séries & Streaming</h1>
        <p>Tudo sobre o universo audiovisual em um só lugar. Fique por dentro das últimas novidades.</p>
    </div>
</section>

<!-- FILTROS -->
<div class="categorias">
    <a href="index.php" class="cat-btn geral <?= $categoria_filtro === '' ? 'ativo' : '' ?>">🎭 Todas</a>
    <a href="?categoria=Cinema"    class="cat-btn cinema    <?= $categoria_filtro === 'Cinema'    ? 'ativo' : '' ?>">🎬 Cinema</a>
    <a href="?categoria=Séries"    class="cat-btn series    <?= $categoria_filtro === 'Séries'    ? 'ativo' : '' ?>">📺 Séries</a>
    <a href="?categoria=Streaming" class="cat-btn streaming <?= $categoria_filtro === 'Streaming' ? 'ativo' : '' ?>">▶️ Streaming</a>
    <a href="?categoria=Geral"     class="cat-btn geral     <?= $categoria_filtro === 'Geral'     ? 'ativo' : '' ?>">🌐 Geral</a>
</div>

<!-- NOTÍCIAS -->
<main class="container">
    <?php
    $rows = $noticias->fetchAll(PDO::FETCH_ASSOC);
    if (count($rows) === 0):
    ?>
        <div class="empty-state">
            <div class="icon">🎬</div>
            <h2>Nenhuma notícia encontrada</h2>
            <p>Ainda não há publicações nesta categoria.</p>
        </div>
    <?php else: ?>
    <div class="noticias-grid">
        <?php foreach ($rows as $row): ?>
        <article class="card-noticia">
            <div class="card-img">
                <?php if ($row['imagem']): ?>
                    <img src="<?= htmlspecialchars($row['imagem']) ?>" alt="<?= htmlspecialchars($row['titulo']) ?>">
                <?php else: ?>
                    <?= icone($row['categoria']) ?>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <span class="badge-cat badge-<?= badge($row['categoria']) ?>"><?= htmlspecialchars($row['categoria']) ?></span>
                <a href="noticia.php?id=<?= $row['id'] ?>" class="card-titulo"><?= htmlspecialchars($row['titulo']) ?></a>
                <p class="card-resumo"><?= htmlspecialchars(mb_strimwidth(strip_tags($row['noticia']), 0, 130, '...')) ?></p>
                <div class="card-meta">
                    <span>Por <strong><?= htmlspecialchars($row['nome_autor']) ?></strong> &middot; <?= date('d/m/Y', strtotime($row['data'])) ?></span>
                    <a href="noticia.php?id=<?= $row['id'] ?>">Ler mais →</a>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</main>

<footer class="site-footer">
    <strong>CinePortal</strong> — Cinema, Séries & Streaming &copy; <?= date('Y') ?>
</footer>

</body>
</html>
