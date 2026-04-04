<?php
// /public/index.php

// 1. Inicia a sessão uma única vez para o sistema inteiro
session_start();

// 2. Carrega as configurações e o núcleo de segurança
require_once '../config/database.php';
require_once '../app/core/Autorizacao.php';
require_once '../app/models/PermissaoModel.php';
require_once '../app/controllers/LoginController.php';

// 3. Mini-Roteador (Define qual tela o usuário quer acessar)
// Se não digitar nada na URL, vai para a vitrine por padrão
$rota = $_GET['rota'] ?? 'vitrine';

if ($rota === 'login') {
    // Simula o envio do formulário de login
    $controller = new LoginController();
    $controller->autenticar();
} else {
    // Carrega a tela da vitrine
    require_once '../app/views/vitrine.php';
}
?>