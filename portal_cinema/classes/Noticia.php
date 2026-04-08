<?php
class Noticia {
    private $conn;
    private $table = "noticias";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Listar todas as notícias com nome do autor (página pública)
    public function listarPublicas() {
        $query = "SELECT n.*, u.nome AS nome_autor
                  FROM {$this->table} n
                  INNER JOIN usuarios u ON n.autor = u.id
                  ORDER BY n.data DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Listar por categoria
    public function listarPorCategoria($categoria) {
        $query = "SELECT n.*, u.nome AS nome_autor
                  FROM {$this->table} n
                  INNER JOIN usuarios u ON n.autor = u.id
                  WHERE n.categoria = ?
                  ORDER BY n.data DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$categoria]);
        return $stmt;
    }

    // Buscar notícia por ID
    public function lerPorId($id) {
        $query = "SELECT n.*, u.nome AS nome_autor
                  FROM {$this->table} n
                  INNER JOIN usuarios u ON n.autor = u.id
                  WHERE n.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Notícias do usuário logado
    public function listarPorAutor($autor_id) {
        $query = "SELECT * FROM {$this->table} WHERE autor = ? ORDER BY data DESC";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute([$autor_id]);
        return $stmt;
    }

    // Criar notícia
    public function criar($titulo, $noticia, $autor, $imagem, $categoria) {
        $query = "INSERT INTO {$this->table} (titulo, noticia, autor, imagem, categoria) VALUES (?, ?, ?, ?, ?)";
        $stmt  = $this->conn->prepare($query);
        return $stmt->execute([$titulo, $noticia, $autor, $imagem, $categoria]);
    }

    // Atualizar notícia (somente autor)
    public function atualizar($id, $titulo, $noticia, $imagem, $categoria, $autor_id) {
        $query = "UPDATE {$this->table} SET titulo = ?, noticia = ?, imagem = ?, categoria = ?
                  WHERE id = ? AND autor = ?";
        $stmt  = $this->conn->prepare($query);
        return $stmt->execute([$titulo, $noticia, $imagem, $categoria, $id, $autor_id]);
    }

    // Deletar notícia (somente autor)
    public function deletar($id, $autor_id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ? AND autor = ?");
        return $stmt->execute([$id, $autor_id]);
    }

    // Contar notícias
    public function contar() {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM {$this->table}");
        $stmt->execute();
        return $stmt->fetchColumn();
    }
}
?>
