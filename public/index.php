<?php
// /public/index.php
session_start();

// 1. Carrega as configurações (O database.php retorna a conexão $pdo)
$pdo = require_once '../config/database.php';

// 2. Carrega as dependências
require_once '../app/core/Autorizacao.php';
require_once '../app/models/PermissaoModel.php';
require_once '../app/models/VeiculoModel.php';
require_once '../app/controllers/LoginController.php';

$rota = $_GET['rota'] ?? 'vitrine';

if ($rota === 'login') {
    $controller = new LoginController();
    $controller->autenticar();
} else {
    // Busca os carros não vendidos no banco de dados
    $veiculoModel = new VeiculoModel($pdo);
    $listaDeCarros = $veiculoModel->listarEstoqueDisponivel();
    
    // Carrega a tela passando a variável $listaDeCarros
    require_once '../app/views/vitrine.php';
}
?>