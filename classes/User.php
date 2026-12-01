<?php
class User {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function login(string $login, string $password): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE login = :login LIMIT 1");
        $stmt->execute([':login' => trim($login)]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }

    public function readAll(): array {
        return $this->conn->query("SELECT id_user, login, role, full_name, department FROM users ORDER BY id_user ASC")->fetchAll();
    }

    public function create(string $login, string $password, string $role, string $fullName, string $department): bool {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare(
            "INSERT INTO users (login, password, role, full_name, department) VALUES (:login, :password, :role, :full_name, :department)"
        );
        return $stmt->execute([
            ':login' => trim($login),
            ':password' => $hash,
            ':role' => $role,
            ':full_name' => trim($fullName),
            ':department' => trim($department),
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id_user = :id");
        return $stmt->execute([':id' => $id]);
    }
}