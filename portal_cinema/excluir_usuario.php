<?php
require_once './verifica_login.php';
include_once './config/conexao.php';
include_once './classes/Usuario.php';

$obj = new Usuario($db);
$obj->deletar($_SESSION['usuario_id']);

session_destroy();
header('Location: index.php');
exit();
?>
