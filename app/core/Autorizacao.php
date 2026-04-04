<?php
// /app/core/Autorizacao.php

class Autorizacao {
    
    public static function temPermissao($recurso, $acao) {
        if (!isset($_SESSION['logado']) || !isset($_SESSION['permissoes'])) {
            return false;
        }
        
        $chaveSolicitada = $recurso . ':' . $acao;
        $chaveMestre = '*:*'; 
        
        return in_array($chaveSolicitada, $_SESSION['permissoes']) || in_array($chaveMestre, $_SESSION['permissoes']);
    }
}