<?php
require_once 'controller/SelecaoController.php';

$app = new SelecaoController();

$action = $_GET['action'] ?? '';
$app->salvar();

switch ($action){
    case 'novo':
        require_once 'view/nova-selecao.php';
        break;
    
    default:
        $app->index();
        break;
}

?>