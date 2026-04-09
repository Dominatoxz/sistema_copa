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

        public function inserirNova($dados){
            $query = "INSERT INTO " .$this->table. " (nome, grupo, titulos, data_criacao) VALUES (:nome, :grupo, :titulos, :data_criacao)";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(":nome", $dados['nome']);
            $stmt->bindParam(":grupo", $dados['grupo']);
            $stmt->bindParam(":titulos", $dados['titulos']);
            $stmt->bindParam(":data_criacao", $dados['data_criacao']);
            
            return $stmt->execute();
        }
    }
?>