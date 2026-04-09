<?php
require_once './config/Database.php';
require_once './model/Selecao.php';

class SelecaoController{
    private $db;
    private $selecao;

    public function __construct(){
        $database = new Database();
        $this->db = $database->getConnection();
        $this->selecao = new Selecao($this->db);
    }

    public function index(){
        $selecoes = $this->selecao->verTodas();
        require_once './view/lista-selecoes.php';
    }

    public function salvar(){
        if ($_SERVER['REQUEST_METHOD'] == 'POST'){
            $dados = [
                'nome' => htmlspecialchars(trim($_POST['nome']), ENT_QUOTES, 'UTF-8'),
                'grupo' => htmlspecialchars(trim($_POST['grupo']), ENT_QUOTES, 'UTF-8'),
                'titulos' => htmlspecialchars(trim($_POST['titulos']), ENT_QUOTES, 'UTF-8'),
                'data_criacao' => htmlspecialchars(trim($_POST['data_criacao']), ENT_QUOTES, 'UTF-8'),
            ];

            if (empty($dados['nome']) || empty($dados['grupo']) || empty($dados['titulos']) || empty($dados['data_criacao'])){
                header("Location: index.php?status=erro&msg=Esse campo é obrigatório!");
                exit;
            }

            if ($this->selecao->inserirNova($dados)){
                header("Location: index.php?status=sucesso");
                exit();
            } else {
                header("Location: index.php?status=erro");
                exit();
            }
        }
    }
    
}
?>