<?php
    class Selecao {
        private $conn;
        private $table = "selecoes";
        
        public function __construct($db){
            $this->conn = $db;
        }

        public function verTodas(){
            $query = "SELECT * FROM " .$this->table. " ORDER BY titulos ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function salvarSelecao($infos){
            $query = "INSERT INTO " .$this->table. " (nome, grupo, titulos, data_criacao) VALUES (:nome, :grupo, :titulos, :data_criacao)";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':nome', $infos['nome']);
            $stmt->bindParam(':grupo', $infos['grupo']);
            $stmt->bindParam(':titulos', $infos['titulos']);
            $stmt->bindParam(':data_criacao', $infos['data_criacao']);
            
            return $stmt->execute();
        }

    }
?>