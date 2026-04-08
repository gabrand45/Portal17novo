<?php
require_once './verifica_login.php';
include_once './config/conexao.php';
include_once './classes/Noticia.php';

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$obj = new Noticia($db);
$obj->deletar((int)$_GET['id'], $_SESSION['usuario_id']);

header('Location: dashboard.php');
exit();
?>
