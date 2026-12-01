<?php
class DocType {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function readAll(): array {
        return $this->conn->query("SELECT * FROM doc_types ORDER BY id_type ASC")->fetchAll();
    }

    public function create(string $typeName, string $code, int $normDays, string $description): bool {
        $stmt = $this->conn->prepare(
            "INSERT INTO doc_types (type_name, category_code, norm_days, description)
             VALUES (:type_name, :code, :norm_days, :description)"
        );
        return $stmt->execute([
            ':type_name' => trim($typeName),
            ':code' => strtoupper(trim($code)),
            ':norm_days' => $normDays,
            ':description' => trim($description),
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM doc_types WHERE id_type = :id");
        return $stmt->execute([':id' => $id]);
    }
}