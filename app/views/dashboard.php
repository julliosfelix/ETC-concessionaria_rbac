<?php
// /app/views/dashboard.php
require_once '../app/core/Autorizacao.php';
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard Concessionária</title></head>
<body>
    <h1>Painel Principal</h1>

    <?php if (Autorizacao::temPermissao('veiculo', 'criar')): ?>
        <button>Cadastrar Novo Veículo</button>
    <?php endif; ?>

    <?php if (Autorizacao::temPermissao('venda', 'ler_tudo')): ?>
        <button>Ver Relatório de Vendas</button>
    <?php endif; ?>

</body>
</html>