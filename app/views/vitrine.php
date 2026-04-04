<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Vitrine da Concessionária</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px;">

    <h1>Estoque Disponível</h1>

    <div style="background: #eee; padding: 10px; margin-bottom: 20px;">
        <?php if (!isset($_SESSION['logado'])): ?>
            <p><a href="index.php?rota=login">Fazer Login no Sistema</a></p>
        <?php else: ?>
            <p>Sessão Ativa. Chaves: <b><?= implode(', ', $_SESSION['permissoes']) ?></b></p>
        <?php endif; ?>
    </div>

    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
        <?php foreach ($listaDeCarros as $carro): ?>
            
            <div style="border: 1px solid #ccc; padding: 15px; width: 250px; border-radius: 5px;">
                <h3><?= htmlspecialchars($carro['modelo']) ?> (<?= $carro['ano'] ?>)</h3>
                
                <?php 
                // A REGRA DE NEGÓCIO DA FLAG E DA PERMISSÃO
                // Se a flag é zero (oculto) E o usuário NÃO tem a permissão de ler preço oculto...
                if ($carro['exibir_preco'] == 0 && !Autorizacao::temPermissao('veiculo', 'ler_preco_oculto')): 
                ?>
                    <p style="color: red; font-size: 16px; font-weight: bold;">
                        Preço sob consulta 🔒
                    </p>
                    <button disabled style="background: #ccc;">Venda Bloqueada</button>
                    
                <?php else: ?>
                    <p style="color: green; font-size: 18px; font-weight: bold;">
                        R$ <?= number_format($carro['preco'], 2, ',', '.') ?> 🔓
                    </p>
                    <button style="background: #28a745; color: white; border: none; padding: 8px 12px; cursor: pointer;">
                        Efetivar Venda
                    </button>
                <?php endif; ?>
                
            </div>
            
        <?php endforeach; ?>
    </div>

</body>
</html>