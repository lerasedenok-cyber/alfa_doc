<?php
class Counterparty {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function readAll(): array {
        return $this->conn->query("SELECT * FROM counterparties ORDER BY id_counterparty DESC")->fetchAll();
    }

    public function readOne(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM counterparties WHERE id_counterparty = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $fullName, string $phone, string $email, string $address, string $regDate): bool {
        $stmt = $this->conn->prepare(
            "INSERT INTO counterparties (full_name, phone, email, address, registration_date)
             VALUES (:full_name, :phone, :email, :address, :reg_date)"
        );
        return $stmt->execute([
            ':full_name' => trim($fullName),
            ':phone' => trim($phone),
            ':email' => trim($email),
            ':address' => trim($address),
            ':reg_date' => $regDate,
        ]);
    }

    public function update(int $id, string $fullName, string $phone, string $email, string $address, string $regDate): bool {
        $stmt = $this->conn->prepare(
            "UPDATE counterparties
             SET full_name = :full_name, phone = :phone, email = :email, address = :address, registration_date = :reg_date
             WHERE id_counterparty = :id"
        );
        return $stmt->execute([
            ':id' => $id,
            ':full_name' => trim($fullName),
            ':phone' => trim($phone),
            ':email' => trim($email),
            ':address' => trim($address),
            ':reg_date' => $regDate,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM counterparties WHERE id_counterparty = :id");
        return $stmt->execute([':id' => $id]);
    }
}