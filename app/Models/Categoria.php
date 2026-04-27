<?php
// app/Models/Categoria.php

class Categoria {
    // Conexão com o banco de dados e o nome da tabela
    private $conn;
    private $table_name = "categorias";

    // Propriedades do objeto (idênticas às colunas do banco)
    public $id;
    public $nome;
    public $descricao;

    // Quando o objeto for criado, ele precisa receber a conexão com o banco
    public function __construct($db) {
        $this->conn = $db;
    }

    // Método para Ler/Listar as categorias (O 'Select' do CRUD)
    public function ler() {
        // Escrevemos o comando SQL
        $query = "SELECT id, nome, descricao FROM " . $this->table_name . " ORDER BY nome ASC";

        // Preparamos a execução de forma segura
        $stmt = $this->conn->prepare($query);

        // Executamos no banco
        $stmt->execute();

        // Retornamos o resultado
        return $stmt;
    }
    // Método para Criar/Inserir (O 'Create' do CRUD)
    public function criar() {
        // A query SQL de inserção usando parâmetros seguros (:nome, :descricao)
        $query = "INSERT INTO " . $this->table_name . " (nome, descricao) VALUES (:nome, :descricao)";
        $stmt = $this->conn->prepare($query);

        // Limpa os dados para evitar que usuários injetem código malicioso
        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->descricao = htmlspecialchars(strip_tags($this->descricao));

        // Vincula os valores do objeto à query SQL
        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":descricao", $this->descricao);

        // Executa a query e retorna verdadeiro se der certo
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para Deletar (O 'Delete' do CRUD)
    public function excluir() {
        // A query SQL que apaga pelo ID
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        // Limpa o ID e vincula à query
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);

        // Executa a exclusão
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    // Busca os dados de UMA categoria específica para preencher o formulário
    public function buscarPorId() {
        $query = "SELECT nome, descricao FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();

        // Pega o resultado e guarda nas propriedades do objeto
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $this->nome = $row['nome'];
        $this->descricao = $row['descricao'];
    }

    // Método para Atualizar (O 'Update' do CRUD)
    public function atualizar() {
        $query = "UPDATE " . $this->table_name . " SET nome = :nome, descricao = :descricao WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->descricao = htmlspecialchars(strip_tags($this->descricao));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":descricao", $this->descricao);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    
}
?>