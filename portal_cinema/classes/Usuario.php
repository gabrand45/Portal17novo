<?php
class Usuario {
    private $conn;
    private $table = "usuarios";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function registrar($nome, $sexo, $fone, $email, $senha) {
        $query = "INSERT INTO {$this->table} (nome, sexo, fone, email, senha) VALUES (?, ?, ?, ?, ?)";
        $stmt  = $this->conn->prepare($query);
        $hash  = password_hash($senha, PASSWORD_BCRYPT);
        return $stmt->execute([$nome, $sexo, $fone, $email, $hash]);
    }

    public function login($email, $senha) {
        $query = "SELECT * FROM {$this->table} WHERE email = ?";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            return $usuario;
        }
        return false;
    }

    public function lerTodos() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} ORDER BY nome");
        $stmt->execute();
        return $stmt;
    }

    public function lerPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar($id, $nome, $sexo, $fone, $email) {
        $query = "UPDATE {$this->table} SET nome = ?, sexo = ?, fone = ?, email = ? WHERE id = ?";
        $stmt  = $this->conn->prepare($query);
        return $stmt->execute([$nome, $sexo, $fone, $email, $id]);
    }

    public function deletar($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function emailExiste($email, $excludeId = null) {
        $query = "SELECT id FROM {$this->table} WHERE email = ?";
        $params = [$email];
        if ($excludeId) {
            $query  .= " AND id != ?";
            $params[] = $excludeId;
        }
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetch() !== false;
    }
}
?>
