<?php
require_once './controller/SelecaoController.php';

$app = new SelecaoController();

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? null;
$app->salvar();

switch ($action){
    case 'novo':
        require_once './view/nova-selecao.php';
        break;
    
    default:
        $app->index();
        break;
}

?>