<?php
// /app/controllers/LoginController.php

class LoginController {
    
    public function autenticar() {
        global $pdo; // Pega a conexão instanciada no database.php
        
        // Em um cenário real, aqui o aluno faria o SELECT validando email e senha_hash.
        // Vamos simular que validamos o e-mail 'gerente@carta.com.br' e descobrimos que o ID dele é 1.
        $usuario_id_validado = 1; 
        
        // 1. Instancia o Model e busca as permissões do banco
        $permissaoModel = new PermissaoModel($pdo);
        $arrayPermissoes = $permissaoModel->obterPermissoesPorUsuario($usuario_id_validado);
        
        // 2. Guarda tudo na sessão
        $_SESSION['logado'] = true;
        $_SESSION['usuario_id'] = $usuario_id_validado;
        $_SESSION['permissoes'] = $arrayPermissoes; 
        
        // 3. Redireciona de volta para a vitrine
        header("Location: index.php?rota=vitrine");
        exit;
    }
}
?>