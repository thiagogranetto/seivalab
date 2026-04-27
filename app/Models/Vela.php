<?php
// app/Models/Vela.php

class Vela {
    private $conn;
    private $table_name = "velas";

    public $id;
    public $nome;
    public $id_categoria;
    public $peso_gramas;
    public $preco;
    public $descricao;
    public $imagem; // NOVO!

    public function __construct($db) {
        $this->conn = $db;
    }

    public function ler() {
        // Adicionamos o v.imagem aqui
        $query = "SELECT v.id, v.nome, v.peso_gramas, v.preco, v.imagem, c.nome as nome_categoria 
                  FROM " . $this->table_name . " v
                  LEFT JOIN categorias c ON v.id_categoria = c.id
                  ORDER BY v.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function criar() {
        // Adicionamos a imagem no comando SQL
        $query = "INSERT INTO " . $this->table_name . " 
                  (nome, id_categoria, peso_gramas, preco, descricao, imagem) 
                  VALUES (:nome, :id_categoria, :peso_gramas, :preco, :descricao, :imagem)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":id_categoria", $this->id_categoria);
        $stmt->bindParam(":peso_gramas", $this->peso_gramas);
        $stmt->bindParam(":preco", $this->preco);
        $stmt->bindParam(":descricao", $this->descricao);
        $stmt->bindParam(":imagem", $this->imagem); // NOVO!

        return $stmt->execute();
    }

    public function buscarPorId() {
        $query = "SELECT nome, id_categoria, peso_gramas, preco, descricao FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->nome = $row['nome'];
            $this->id_categoria = $row['id_categoria'];
            $this->peso_gramas = $row['peso_gramas'];
            $this->preco = $row['preco'];
            $this->descricao = $row['descricao'];
        }
    }

    public function atualizar() {
        $query = "UPDATE " . $this->table_name . " 
                  SET nome = :nome, id_categoria = :id_categoria, peso_gramas = :peso_gramas, preco = :preco, descricao = :descricao 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":id_categoria", $this->id_categoria);
        $stmt->bindParam(":peso_gramas", $this->peso_gramas);
        $stmt->bindParam(":preco", $this->preco);
        $stmt->bindParam(":descricao", $this->descricao);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    public function excluir() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }
}
?>