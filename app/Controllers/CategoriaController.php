<?php
// app/Controllers/CategoriaController.php

// Puxamos os arquivos que vamos precisar
require_once 'app/Config/Database.php';
require_once 'app/Models/Categoria.php';

class CategoriaController {
    
    // Esta função vai ser a ação principal (a página inicial das categorias)
    public function index() {
        $database = new Database();
        $db = $database->getConnection();
        $categoria = new Categoria($db);

        $stmt = $categoria->ler();

        // 1. Define qual view será injetada no meio da página
        $conteudo = 'app/Views/categorias/index.php';
        
        // 2. Chama a "casca" principal (Template)
        require_once 'app/Views/template.php';
    }
    public function criar() {
        require_once 'app/Views/categorias/criar.php';
    }

    // Função que recebe os dados do formulário e manda para o Model salvar
    public function salvar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $categoria = new Categoria($db);

            // Pega o que o usuário digitou no formulário
            $categoria->nome = $_POST['nome'];
            $categoria->descricao = $_POST['descricao'];

            // Manda criar no banco
            if ($categoria->criar()) {
                // Se salvou com sucesso, redireciona de volta para a lista
                header("Location: index.php");
            } else {
                echo "Erro ao salvar a categoria na Seiva Lab.";
            }
        }
    }
    // Função para excluir uma categoria
    public function excluir() {
        // Verifica se recebemos um ID na URL (ex: index.php?acao=excluir&id=3)
        if (isset($_GET['id'])) {
            $database = new Database();
            $db = $database->getConnection();
            $categoria = new Categoria($db);

            // Passa o ID da URL para o Model
            $categoria->id = $_GET['id'];

            // Manda excluir e volta para a tela inicial
            if ($categoria->excluir()) {
                header("Location: index.php");
            } else {
                echo "Erro ao excluir a categoria da Seiva Lab.";
            }
        }
    }
    // Função para carregar a tela de edição com os dados preenchidos
    public function editar() {
        if (isset($_GET['id'])) {
            $database = new Database();
            $db = $database->getConnection();
            $categoria = new Categoria($db);

            $categoria->id = $_GET['id'];
            $categoria->buscarPorId(); // Puxa os dados lá do Model

            require_once 'app/Views/categorias/editar.php';
        }
    }

    // Função que recebe os dados novos e manda salvar por cima
    public function atualizar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $categoria = new Categoria($db);

            // Pega os dados do formulário (incluindo o ID que virá oculto)
            $categoria->id = $_POST['id'];
            $categoria->nome = $_POST['nome'];
            $categoria->descricao = $_POST['descricao'];

            if ($categoria->atualizar()) {
                header("Location: index.php");
            } else {
                echo "Erro ao atualizar a categoria.";
            }
        }
    }
}
?>