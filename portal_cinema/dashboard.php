<?php
require_once './verifica_login.php';
include_once './config/conexao.php';
include_once './classes/Usuario.php';
include_once './classes/Noticia.php';

$obj_usuario = new Usuario($db);
$obj_noticia = new Noticia($db);

$usuario = $obj_usuario->lerPorId($_SESSION['usuario_id']);
$noticias = $obj_noticia->listarPorAutor($_SESSION['usuario_id']);
$rows = $noticias->fetchAll(PDO::FETCH_ASSOC);

$hora = (int)date('H');
if ($hora >= 6 && $hora < 12)       $saudacao = 'Bom dia';
elseif ($hora >= 12 && $hora < 18)  $saudacao = 'Boa tarde';
else                                 $saudacao = 'Boa noite';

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
    <title>Dashboard — CinePortal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="index.php" class="logo">Cine<span>Portal</span></a>
        <nav class="header-nav">
            <a href="index.php">Portal</a>
            <a href="nova_noticia.php" class="btn-destaque">+ Nova Notícia</a>
            <a href="editar_usuario.php" class="btn-outline" style="border:1px solid var(--border);">Minha Conta</a>
            <a href="logout.php" class="btn-danger">Sair</a>
        </nav>
    </div>
</header>

<div class="dashboard-header">
    <div style="max-width:1200px; margin:0 auto; padding: 0 2rem;">
        <h1><?= $saudacao ?>, <?= htmlspecialchars($usuario['nome']) ?>!</h1>
        <p>Gerencie suas publicações no CinePortal.</p>
    </div>
</div>

<main class="container">

    <div class="stats-row">
        <div class="stat-card">
            <div class="num"><?= count($rows) ?></div>
            <div class="lbl">Minhas notícias</div>
        </div>
        <div class="stat-card">
            <div class="num"><?= $obj_noticia->contar() ?></div>
            <div class="lbl">Total no portal</div>
        </div>
        <div class="stat-card">
            <div class="num"><?= date('d/m') ?></div>
            <div class="lbl">Data de hoje</div>
        </div>
    </div>

    <div class="section-title">Minhas Publicações</div>

    <?php if (count($rows) === 0): ?>
        <div class="empty-state">
            <div class="icon">📝</div>
            <h2>Nenhuma notícia publicada ainda</h2>
            <p>Que tal criar sua primeira publicação?</p>
            <br>
            <a href="nova_noticia.php" class="btn btn-primary">+ Publicar Notícia</a>
        </div>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Título</th>
                    <th>Categoria</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td>
                        <a href="noticia.php?id=<?= $row['id'] ?>" style="color:var(--text);text-decoration:none;" 
                           onmouseover="this.style.color='var(--gold)'" onmouseout="this.style.color='var(--text)'">
                            <?= htmlspecialchars(mb_strimwidth($row['titulo'], 0, 60, '...')) ?>
                        </a>
                    </td>
                    <td><span class="badge-cat badge-<?= badge($row['categoria']) ?>"><?= htmlspecialchars($row['categoria']) ?></span></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['data'])) ?></td>
                    <td>
                        <div class="td-acoes">
                            <a href="editar_noticia.php?id=<?= $row['id'] ?>" class="btn btn-outline btn-sm">✏️ Editar</a>
                            <a href="excluir_noticia.php?id=<?= $row['id'] ?>" class="btn btn-danger-outline btn-sm"
                               onclick="return confirm('Excluir esta notícia?')">🗑️</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

</main>

<footer class="site-footer">
    <strong>CinePortal</strong> — Cinema, Séries & Streaming &copy; <?= date('Y') ?>
</footer>

</body>
</html>
