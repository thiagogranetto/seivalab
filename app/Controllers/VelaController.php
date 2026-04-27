<?php
// app/Controllers/VelaController.php

require_once 'app/Config/Database.php';
require_once 'app/Models/Vela.php';
require_once 'app/Models/Categoria.php'; 

class VelaController {
    
    public function index() {
        $database = new Database();
        $db = $database->getConnection();
        $vela = new Vela($db);
        
        $stmt = $vela->ler();
        
        $conteudo = 'app/Views/velas/index.php';
        require_once 'app/Views/template.php';
    }

    public function criar() {
        $database = new Database();
        $db = $database->getConnection();
        
        $categoria = new Categoria($db);
        $stmt_categorias = $categoria->ler();

        $conteudo = 'app/Views/velas/criar.php';
        require_once 'app/Views/template.php';
    }

   public function salvar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $vela = new Vela($db);

            $vela->nome = $_POST['nome'];
            $vela->id_categoria = $_POST['id_categoria'];
            $vela->peso_gramas = $_POST['peso_gramas'];
            $vela->preco = $_POST['preco'];
            $vela->descricao = $_POST['descricao'];

            // LÓGICA DE UPLOAD DA IMAGEM
            $vela->imagem = null; // Padrão é sem imagem
            
            // Verifica se o usuário enviou um arquivo e se não deu erro
            if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
                $arquivo = $_FILES['imagem'];
                
                // Pega a extensão (ex: jpg, png)
                $extensao = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
                
                // Cria um nome único usando a data/hora para não dar conflito (ex: 64a8b9c...jpg)
                $nome_unico = uniqid() . "." . $extensao;
                
                // Define o caminho para onde a foto vai ser movida
                $caminho_destino = "public/img/velas/" . $nome_unico;
                
                // Move o arquivo da pasta temporária do XAMPP para a nossa pasta da Seiva Lab
                if (move_uploaded_file($arquivo['tmp_name'], $caminho_destino)) {
                    $vela->imagem = $nome_unico; // Salva só o nome no banco!
                }
            }

            if ($vela->criar()) {
                header("Location: index.php?entidade=vela");
            } else {
                echo "Erro ao cadastrar a vela.";
            }
        }
    }

    public function editar() {
        if (isset($_GET['id'])) {
            $database = new Database();
            $db = $database->getConnection();
            
            $vela = new Vela($db);
            $vela->id = $_GET['id'];
            $vela->buscarPorId();

            $categoria = new Categoria($db);
            $stmt_categorias = $categoria->ler();

            $conteudo = 'app/Views/velas/editar.php';
            require_once 'app/Views/template.php';
        }
    }

    public function atualizar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $vela = new Vela($db);

            $vela->id = $_POST['id'];
            $vela->nome = $_POST['nome'];
            $vela->id_categoria = $_POST['id_categoria'];
            $vela->peso_gramas = $_POST['peso_gramas'];
            $vela->preco = $_POST['preco'];
            $vela->descricao = $_POST['descricao'];

            if ($vela->atualizar()) {
                header("Location: index.php?entidade=vela");
            } else {
                echo "Erro ao atualizar a vela.";
            }
        }
    }

    public function excluir() {
        if (isset($_GET['id'])) {
            $database = new Database();
            $db = $database->getConnection();
            $vela = new Vela($db);

            $vela->id = $_GET['id'];

            if ($vela->excluir()) {
                header("Location: index.php?entidade=vela");
            } else {
                echo "Erro ao excluir a vela.";
            }
        }
    }
}
?>