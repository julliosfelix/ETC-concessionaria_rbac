<?php
// /app/models/VeiculoModel.php

class VeiculoModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listarEstoqueDisponivel() {
        // Traz apenas os veículos que não têm registro de venda
        $sql = "
            SELECT v.* FROM veiculo v
            LEFT JOIN venda vd ON v.id = vd.veiculo_id
            WHERE vd.data_venda IS NULL
        ";
        
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>