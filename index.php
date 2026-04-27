<?php
// seivalab/index.php

$entidade = isset($_GET['entidade']) ? $_GET['entidade'] : 'categoria';
$acao = isset($_GET['acao']) ? $_GET['acao'] : 'index';

// Direciona para o gerente correto
if ($entidade == 'vela') {
    require_once 'app/Controllers/VelaController.php';
    $controller = new VelaController();
} else {
    require_once 'app/Controllers/CategoriaController.php';
    $controller = new CategoriaController();
}

// Executa a ação
if ($acao == 'criar') { $controller->criar(); }
elseif ($acao == 'salvar') { $controller->salvar(); }
elseif ($acao == 'editar') { $controller->editar(); }
elseif ($acao == 'atualizar') { $controller->atualizar(); }
elseif ($acao == 'excluir') { $controller->excluir(); }
else { $controller->index(); }
?>